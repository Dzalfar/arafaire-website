<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Auth;
use Illuminate\Support\Str;
use Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Pekerja;
use App\Models\Lowongan;
use Barryvdh\DomPDF\Facade\Pdf;

class PekerjaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $lowonganList = Lowongan::orderBy('posisi', 'asc')->get(['id', 'posisi']);
        return Inertia::render('Pekerja/Index', [
            'lowonganList' => $lowonganList
        ]);
    }

    private function authorizeWorkerAccess(Pekerja $pekerja): void
    {
        $admin = auth()->guard('admin')->user();
        if ($admin && $admin->isAdminIndonesia() && (int) $pekerja->created_by !== (int) $admin->id) {
            abort(403, 'Anda hanya dapat mengakses biodata yang Anda buat sendiri.');
        }
    }

    public function data(Request $request)
    {
        $allowedSorts = ['id', 'nama', 'kode_pekerja', 'tanggal_masuk', 'tanggal_diterima', 'status', 'created_at'];
        $sort = in_array($request->sort, $allowedSorts, true) ? $request->sort : 'id';
        $sortDir = strtolower((string) $request->sortDir) === 'asc' ? 'asc' : 'desc';
        $admin = auth()->guard('admin')->user();

        $query = Pekerja::with(['lowongan'])
            ->when($admin && $admin->isAdminIndonesia(), function ($q) use ($admin) {
                $q->where('created_by', $admin->id);
            })
            ->when($request->q, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'LIKE', '%' . $search . '%')
                        ->orWhere('kode_pekerja', 'LIKE', '%' . $search . '%')
                        ->orWhere('tempat_lahir', 'LIKE', '%' . $search . '%')
                        ->orWhere('alamat', 'LIKE', '%' . $search . '%')
                        ->orWhere('phone', 'LIKE', '%' . $search . '%');
                });
            })
            ->when($request->lowongan_id, function ($q, $lowonganId) {
                $q->where('lowongan_id', $lowonganId);
            })
            ->when($request->status && $request->status !== 'all', function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->orderBy($sort, $sortDir);

        if ($request->limit) {
            $limit = min(100, max(1, (int) $request->limit));
            $data = $query->paginate($limit);
        } else {
            $data = $query->get();
        }

        return response()->json($data);
    }

    private function generateUniqueKodePekerja(): string
    {
        $nextNumber = (int) (Pekerja::withTrashed()->max('id') ?? 0) + 1;
        do {
            $kode = 'ARF-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Pekerja::withTrashed()->where('kode_pekerja', $kode)->exists());

        return $kode;
    }

    public function create()
    {
        $lowonganList = Lowongan::orderBy('posisi', 'asc')->get();
        $defaultKode = $this->generateUniqueKodePekerja();

        return Inertia::render('Pekerja/Form', [
            'editMode' => false,
            'value' => null,
            'lowonganList' => $lowonganList,
            'defaultKode' => $defaultKode,
            'workPreferenceOptions' => \App\Models\WorkPreference::orderedList(),
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'lowongan_id' => 'required|exists:lowongan,id',
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'phone' => 'nullable|string|max:150',
            'tanggal_masuk' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'foto_passport' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'foto_sim' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];

        $pesan = [
            'lowongan_id.required' => 'Job category is required!',
            'nama.required' => 'Candidate full name is required!',
            'tempat_lahir.required' => 'Place of birth is required!',
            'tanggal_lahir.required' => 'Date of birth is required!',
            'alamat.required' => 'Home address is required!',
            'phone.max' => 'Phone number may not exceed 150 characters!',
            'tanggal_masuk.required' => 'Join date is required!',
            'foto.image' => 'Main photo must be an image!',
            'foto.mimes' => 'Main photo must be JPEG, PNG, JPG, or WEBP!',
            'foto.max' => 'Main photo may not exceed 5 MB!',
            'foto_passport.image' => 'Passport photo must be an image!',
            'foto_passport.max' => 'Passport photo may not exceed 5 MB!',
            'foto_sim.image' => 'Driving license photo must be an image!',
            'foto_sim.max' => 'Driving license photo may not exceed 5 MB!',
        ];

        $validator = Validator::make($request->all(), $rules, $pesan);
        if ($validator->fails()) {
            return back()->withErrors($validator->errors());
        }

        DB::beginTransaction();
        try {
            $pekerja = new Pekerja();
            $this->fillPekerjaData($pekerja, $request);
            $pekerja->save();

            DB::commit();

            if ($request->direct_pdf == '1' || $request->direct_pdf === true) {
                return redirect()->route('admin.pekerja.show', [
                    'id' => $pekerja->id,
                    'auto_pdf' => 1
                ])->with('success', 'Worker biodata saved successfully!');
            }

            return redirect()->route('admin.pekerja.index')->with('success', 'Worker biodata added successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to save biodata: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $pekerja = Pekerja::with(['lowongan', 'pemesanan'])->findOrFail($id);
        $this->authorizeWorkerAccess($pekerja);

        $documents = [];
        if (\Illuminate\Support\Facades\Schema::hasTable('pekerja_documents')) {
            $documents = $pekerja->documents()->get();
        }

        $admin = auth()->guard('admin')->user();
        $canManageDocuments = $admin && ($admin->isOwner() || $admin->isAdminBrunei());

        return Inertia::render('Pekerja/Show', [
            'data' => $pekerja,
            'documents' => $documents,
            'canManageDocuments' => $canManageDocuments,
        ]);
    }

    public function edit($id)
    {
        $pekerja = Pekerja::findOrFail($id);
        $this->authorizeWorkerAccess($pekerja);
        $lowonganList = Lowongan::orderBy('posisi', 'asc')->get();

        return Inertia::render('Pekerja/Form', [
            'editMode' => true,
            'value' => $pekerja,
            'lowonganList' => $lowonganList,
            'defaultKode' => $pekerja->kode_pekerja,
            'workPreferenceOptions' => \App\Models\WorkPreference::orderedList(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'lowongan_id' => 'required|exists:lowongan,id',
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'phone' => 'nullable|string|max:150',
            'tanggal_masuk' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'foto_passport' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'foto_sim' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator->errors());
        }

        DB::beginTransaction();
        try {
            $pekerja = Pekerja::findOrFail($id);
            $this->authorizeWorkerAccess($pekerja);
            $this->fillPekerjaData($pekerja, $request);
            $pekerja->save();

            DB::commit();

            if ($request->direct_pdf == '1' || $request->direct_pdf === true) {
                return redirect()->route('admin.pekerja.show', [
                    'id' => $pekerja->id,
                    'auto_pdf' => 1
                ])->with('success', 'Worker biodata updated successfully!');
            }

            return redirect()->route('admin.pekerja.index')->with('success', 'Worker biodata updated successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to update biodata: ' . $e->getMessage()]);
        }
    }

    private function fillPekerjaData(Pekerja $pekerja, Request $request)
    {
        $pekerja->lowongan_id = $request->lowongan_id;
        $requestedKode = trim((string) $request->kode_pekerja);
        if ($requestedKode !== '') {
            $kodeTaken = Pekerja::withTrashed()
                ->where('kode_pekerja', $requestedKode)
                ->when($pekerja->exists, fn ($q) => $q->where('id', '!=', $pekerja->id))
                ->exists();
            $pekerja->kode_pekerja = $kodeTaken ? $this->generateUniqueKodePekerja() : $requestedKode;
        } else {
            $pekerja->kode_pekerja = $pekerja->exists && $pekerja->kode_pekerja
                ? $pekerja->kode_pekerja
                : $this->generateUniqueKodePekerja();
        }
        if (!$pekerja->exists) {
            $admin = auth()->guard('admin')->user();
            $pekerja->created_by = $admin?->id;
            $pekerja->source = ($admin && $admin->isAdminIndonesia()) ? 'admin_indonesia' : 'admin';
        }
        $nationality = trim((string) ($request->warganegara ?: 'Indonesia'));
        $countryId = \App\Models\Country::whereRaw('LOWER(name) = ?', [strtolower($nationality)])->value('id')
            ?? \App\Models\Country::where('iso_code', 'ID')->value('id');
        if ($countryId && empty($pekerja->country_id)) {
            $pekerja->country_id = $countryId;
        }
        $pekerja->nama = $request->nama;
        $pekerja->tempat_lahir = $request->tempat_lahir;
        $pekerja->tanggal_lahir = $request->tanggal_lahir;
        $pekerja->umur = $request->umur ?: Carbon::parse($request->tanggal_lahir)->age;
        $pekerja->jenis_kelamin = $request->jenis_kelamin ?: 'Perempuan';
        $pekerja->status_perkawinan = $request->status_perkawinan ?: 'Married';
        $pekerja->tinggi_badan = $request->tinggi_badan;
        $pekerja->berat_badan = $request->berat_badan;

        $pekerja->jumlah_anak = $request->jumlah_anak;
        $pekerja->umur_anak_laki = $request->umur_anak_laki;
        $pekerja->umur_anak_perempuan = $request->umur_anak_perempuan;
        $pekerja->umur_saudara_laki = $request->umur_saudara_laki;
        $pekerja->umur_saudara_perempuan = $request->umur_saudara_perempuan;
        $pekerja->anak_ke = $request->anak_ke;

        $pekerja->suku = $request->suku;
        $pekerja->agama = $request->agama ?: 'Islam';
        $pekerja->warganegara = $request->warganegara ?: 'Indonesia';

        $pekerja->nama_pasangan = $request->nama_pasangan;
        $pekerja->umur_pasangan = $request->umur_pasangan;
        $pekerja->nama_ayah = $request->nama_ayah;
        $pekerja->umur_ayah = $request->umur_ayah;
        $pekerja->nama_ibu = $request->nama_ibu;
        $pekerja->umur_ibu = $request->umur_ibu;

        $pekerja->alamat = $request->alamat;
        $pekerja->phone = $request->phone;
        $pekerja->kerja_terakhir = $request->kerja_terakhir;
        $pengalaman = $request->pengalaman_kerja;
        if (is_string($pengalaman)) {
            $decodedExp = json_decode($pengalaman, true);
            $pengalaman = is_array($decodedExp) ? $decodedExp : [];
        }
        if (is_array($pengalaman)) {
            $pekerja->pengalaman_kerja = array_values(array_filter(array_map(function ($item) {
                if (!is_array($item)) {
                    return null;
                }
                $negara = trim((string) ($item['negara_tempat'] ?? ''));
                $periode = trim((string) ($item['periode'] ?? ''));
                $posisi = trim((string) ($item['posisi_tugas'] ?? ''));
                if ($negara === '' && $periode === '' && $posisi === '') {
                    return null;
                }
                return [
                    'negara_tempat' => $negara,
                    'periode' => $periode,
                    'posisi_tugas' => $posisi,
                ];
            }, $pengalaman)));
        } else {
            $pekerja->pengalaman_kerja = [];
        }
        $pekerja->medical_check = filter_var($request->medical_check, FILTER_VALIDATE_BOOLEAN);

        $pekerja->no_paspor = $request->no_paspor;
        $pekerja->tgl_keluar_paspor = $request->tgl_keluar_paspor ?: null;
        $pekerja->tempat_keluar_paspor = $request->tempat_keluar_paspor;
        $pekerja->tgl_expired_paspor = $request->tgl_expired_paspor ?: null;
        $pekerja->pendidikan_terakhir = $request->pendidikan_terakhir;

        $pekerja->bahasa_indonesia_tulis = $request->bahasa_indonesia_tulis ?: 'GOOD';
        $pekerja->bahasa_indonesia_cakap = $request->bahasa_indonesia_cakap ?: 'GOOD';
        $pekerja->bahasa_inggris_tulis = $request->bahasa_inggris_tulis ?: '-';
        $pekerja->bahasa_inggris_cakap = $request->bahasa_inggris_cakap ?: '-';
        $pekerja->bahasa_mandarin_tulis = $request->bahasa_mandarin_tulis ?: '-';
        $pekerja->bahasa_mandarin_cakap = $request->bahasa_mandarin_cakap ?: '-';

        $pekerja->warna_kulit = $request->warna_kulit ?: 'Tanned';
        $pekerja->skills = $request->filled('skills') ? trim((string) $request->skills) : null;

        $prefs = $request->work_preferences;
        if (is_string($prefs)) {
            $decoded = json_decode($prefs, true);
            $pekerja->work_preferences = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode(',', $prefs)));
        } elseif (is_array($prefs)) {
            $pekerja->work_preferences = $prefs;
        } else {
            $pekerja->work_preferences = [];
        }

        $sim = $request->sim;
        if (is_string($sim)) {
            $decodedSim = json_decode($sim, true);
            $pekerja->sim = is_array($decodedSim) ? $decodedSim : array_filter(array_map('trim', explode(',', $sim)));
        } elseif (is_array($sim)) {
            $pekerja->sim = $sim;
        } else {
            $pekerja->sim = [];
        }

        $pekerja->expected_salary = $request->expected_salary ?: '$450 PER MONTH';
        $pekerja->total_deduction = $request->total_deduction ?: '$1,200 PER ENTRY';
        $pekerja->catatan_salary = $request->catatan_salary;

        $admin = auth()->guard('admin')->user();
        $pekerja->tanggal_masuk = $request->tanggal_masuk ?: now()->toDateString();

        if ($admin && $admin->isAdminIndonesia()) {
            if (!$pekerja->exists) {
                $pekerja->status = 'tersedia';
                $pekerja->tanggal_diterima = null;
                $pekerja->nama_majikan = null;
            }
        } else {
            $pekerja->status = $request->status ?: 'tersedia';

            if ($pekerja->status === 'diterima') {
                $pekerja->tanggal_diterima = $request->tanggal_diterima ?: ($pekerja->tanggal_diterima ?: now()->toDateString());
            } else {
                $pekerja->tanggal_diterima = $request->tanggal_diterima ?: null;
            }

            $pekerja->nama_majikan = $request->nama_majikan;
        }
        $pekerja->catatan_admin = $request->catatan_admin;

        if ($request->hasFile('foto')) {
            $fotoDir = \App\Services\ImageUploadService::storeOptimized($request->file('foto'), 'public', 'pekerja', 1000, 82);
            $pekerja->foto = '/uploads/' . $fotoDir;
        }

        if ($request->hasFile('foto_passport')) {
            $passDir = \App\Services\ImageUploadService::storeOptimized($request->file('foto_passport'), 'local', 'private/pekerja', 1400, 82);
            $pekerja->foto_passport = $passDir;
        }

        if ($request->hasFile('foto_sim')) {
            $simDir = \App\Services\ImageUploadService::storeOptimized($request->file('foto_sim'), 'local', 'private/pekerja', 1400, 82);
            $pekerja->foto_sim = $simDir;
        }
    }

    public function updateStatus(Request $request, $id)
    {
        if (auth()->guard('admin')->user()?->isAdminIndonesia()) {
            abort(403, 'You do not have permission to change worker placement status.');
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:tersedia,dipesan,diterima,nonaktif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid status.',
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();
        try {
            $pekerja = Pekerja::where('id', $id)->lockForUpdate()->firstOrFail();
            $this->authorizeWorkerAccess($pekerja);
            $pekerja->status = $request->status;

            if ($request->status === 'diterima') {
                $pekerja->tanggal_diterima = $request->tanggal_diterima ?: now()->toDateString();
                if ($request->nama_majikan) {
                    $pekerja->nama_majikan = $request->nama_majikan;
                }

                // Sinkronkan ke menu Pesanan Majikan
                $acceptedOrder = \App\Models\Pemesanan::where('pekerja_id', $pekerja->id)
                    ->where('status', 'diterima')
                    ->first();

                if (!$acceptedOrder) {
                    $orderQuery = \App\Models\Pemesanan::where('pekerja_id', $pekerja->id)
                        ->whereIn('status', ['pending', 'dihubungi']);

                    if ($pekerja->nama_majikan) {
                        $matchedByName = (clone $orderQuery)
                            ->where('nama_majikan', 'LIKE', '%' . $pekerja->nama_majikan . '%')
                            ->latest('id')
                            ->first();
                        $acceptedOrder = $matchedByName ?: $orderQuery->orderByRaw("FIELD(status, 'dihubungi', 'pending')")->latest('id')->first();
                    } else {
                        $acceptedOrder = $orderQuery->orderByRaw("FIELD(status, 'dihubungi', 'pending')")->latest('id')->first();
                    }

                    if ($acceptedOrder) {
                        $acceptedOrder->update(['status' => 'diterima']);
                        if (!$pekerja->nama_majikan && $acceptedOrder->nama_majikan) {
                            $pekerja->nama_majikan = $acceptedOrder->nama_majikan;
                        }
                    }
                }

                // Tutup pesanan lain yang masih terbuka untuk pekerja yang sama
                $closeQuery = \App\Models\Pemesanan::where('pekerja_id', $pekerja->id)
                    ->whereIn('status', ['pending', 'dihubungi']);
                if ($acceptedOrder) {
                    $closeQuery->where('id', '!=', $acceptedOrder->id);
                }
                $closeQuery->update(['status' => 'batal']);
            } elseif ($request->status === 'dipesan') {
                $hasActive = \App\Models\Pemesanan::where('pekerja_id', $pekerja->id)
                    ->whereIn('status', ['dihubungi', 'diterima'])
                    ->exists();
                if (!$hasActive) {
                    $latestPending = \App\Models\Pemesanan::where('pekerja_id', $pekerja->id)
                        ->where('status', 'pending')
                        ->latest('id')
                        ->first();
                    if ($latestPending) {
                        $latestPending->update(['status' => 'dihubungi']);
                    }
                }
            } elseif ($request->status === 'tersedia') {
                $pekerja->tanggal_diterima = null;
                $pekerja->nama_majikan = null;

                \App\Models\Pemesanan::where('pekerja_id', $pekerja->id)
                    ->whereIn('status', ['dihubungi', 'diterima'])
                    ->update(['status' => 'batal']);
            }

            if ($request->has('catatan_admin')) {
                $pekerja->catatan_admin = $request->catatan_admin;
            }

            $pekerja->save();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Worker status updated to ' . $pekerja->status_label,
                'data' => $pekerja->fresh(['lowongan']),
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Direct Generate Biodata PDF (Gaya Desain Gambar 1 + Data Lengkap Gambar 2)
     */
    public function pdf(Request $request, $id)
    {
        $pekerja = Pekerja::with('lowongan')->findOrFail($id);
        $this->authorizeWorkerAccess($pekerja);

        // Siapkan foto base64 dengan crop proporsional (400x480) agar memenuhi kotak foto PDF tanpa melebar/gepeng
        $fotoBase64 = null;
        if ($pekerja->foto) {
            $relativePath = ltrim($pekerja->foto, '/');
            $fullPath = public_path($relativePath);
            if (file_exists($fullPath)) {
                $imgData = file_get_contents($fullPath);
                $srcImg = @imagecreatefromstring($imgData);
                if ($srcImg !== false) {
                    $srcW = imagesx($srcImg);
                    $srcH = imagesy($srcImg);
                    $targetW = 400;
                    $targetH = 480;
                    $srcRatio = $srcW / max(1, $srcH);
                    $targetRatio = $targetW / $targetH;

                    if ($srcRatio > $targetRatio) {
                        $cropH = $srcH;
                        $cropW = (int) round($srcH * $targetRatio);
                        $cropX = (int) round(($srcW - $cropW) / 2);
                        $cropY = 0;
                    } else {
                        $cropW = $srcW;
                        $cropH = (int) round($srcW / $targetRatio);
                        $cropX = 0;
                        // Sedikit lebih ke atas agar kepala tidak terpotong
                        $cropY = (int) round(($srcH - $cropH) * 0.2);
                    }

                    $dstImg = imagecreatetruecolor($targetW, $targetH);
                    $white = imagecolorallocate($dstImg, 255, 255, 255);
                    imagefill($dstImg, 0, 0, $white);
                    imagecopyresampled($dstImg, $srcImg, 0, 0, $cropX, $cropY, $targetW, $targetH, $cropW, $cropH);

                    ob_start();
                    imagejpeg($dstImg, null, 92);
                    $jpegData = ob_get_clean();
                    imagedestroy($dstImg);
                    imagedestroy($srcImg);

                    $fotoBase64 = 'data:image/jpeg;base64,' . base64_encode($jpegData);
                } else {
                    $type = pathinfo($fullPath, PATHINFO_EXTENSION);
                    $fotoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($imgData);
                }
            }
        }

        $pdf = Pdf::loadView('pdf.biodata-pekerja', [
            'data' => $pekerja,
            'fotoBase64' => $fotoBase64,
        ]);

        $pdf->setPaper('A4', 'portrait');

        $cleanName = Str::slug($pekerja->nama ?: 'pekerja');
        $filename = 'BIODATA-' . strtoupper($pekerja->kode_pekerja) . '-' . strtoupper($cleanName) . '.pdf';

        if ($request->download == '1') {
            return $pdf->download($filename);
        }

        return $pdf->stream($filename);
    }

    /**
     * Sajikan file dokumen sensitif (SIM & Passport) hanya untuk Admin terautentikasi
     */
    public function dokumen(Request $request, $id, $type)
    {
        if (!in_array($type, ['sim', 'passport'], true)) {
            abort(404);
        }

        $pekerja = Pekerja::findOrFail($id);
        $this->authorizeWorkerAccess($pekerja);
        $path = $type === 'sim' ? $pekerja->foto_sim : $pekerja->foto_passport;

        if (empty($path) || !str_starts_with($path, 'private/') || !Storage::disk('local')->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk('local')->path($path);
        if ($request->download == '1') {
            return response()->download($fullPath);
        }

        return response()->file($fullPath);
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $pekerja = Pekerja::findOrFail($id);
            $this->authorizeWorkerAccess($pekerja);

            $admin = auth()->guard('admin')->user();
            if ($admin && $admin->isAdminIndonesia() && $pekerja->status === 'diterima') {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete a worker who has already been placed/hired.'
                ], 403);
            }

            $pekerja->delete();
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Worker biodata deleted successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete data: ' . $e->getMessage()
            ], 500);
        }
    }
}

