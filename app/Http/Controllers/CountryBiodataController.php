<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BiodataLink;
use App\Models\Lowongan;
use App\Models\Pekerja;
use App\Services\PdfCvService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CountryBiodataController extends Controller
{
    public function show(string $token)
    {
        $link = BiodataLink::with('country')->where('token', $token)->first();

        if (!$link || !$link->isValid() || !$link->country) {
            return Inertia::render('Public/CountryBiodata', [
                'invalid' => true,
                'link' => null,
                'lowonganList' => [],
            ]);
        }

        return Inertia::render('Public/CountryBiodata', [
            'invalid' => false,
            'link' => [
                'token' => $link->token,
                'country' => [
                    'id' => $link->country->id,
                    'name' => $link->country->name,
                    'code' => $link->country->iso_code,
                ],
                'expires_at' => $link->expires_at,
            ],
            'lowonganList' => Lowongan::orderBy('posisi')
                ->get(['id', 'posisi']),
        ]);
    }

    public function store(Request $request, string $token)
    {
        if ($request->filled('website')) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request.',
            ], 422);
        }

        $link = BiodataLink::with('country')->where('token', $token)->first();

        if (!$link || !$link->isValid() || !$link->country) {
            return response()->json([
                'success' => false,
                'message' => 'This biodata link is invalid, inactive, or has expired.',
            ], 403);
        }

        $validated = $request->validate([
            'lowongan_id' => 'required|exists:lowongan,id',
            'nama' => 'required|string|max:150',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'umur' => 'nullable|integer|min:17|max:65',
            'jenis_kelamin' => 'required|in:Perempuan,Laki-Laki,Laki-laki',
            'status_perkawinan' => 'nullable|string|max:50',
            'tinggi_badan' => 'nullable|integer|min:100|max:220',
            'berat_badan' => 'nullable|integer|min:30|max:180',
            'jumlah_anak' => 'nullable|string|max:50',
            'umur_anak_laki' => 'nullable|string|max:100',
            'umur_anak_perempuan' => 'nullable|string|max:100',
            'umur_saudara_laki' => 'nullable|string|max:100',
            'umur_saudara_perempuan' => 'nullable|string|max:100',
            'anak_ke' => 'nullable|string|max:50',
            'suku' => 'nullable|string|max:80',
            'agama' => 'nullable|string|max:50',
            'nama_pasangan' => 'nullable|string|max:120',
            'umur_pasangan' => 'nullable|string|max:30',
            'nama_ayah' => 'nullable|string|max:120',
            'umur_ayah' => 'nullable|string|max:30',
            'nama_ibu' => 'nullable|string|max:120',
            'umur_ibu' => 'nullable|string|max:30',
            'alamat' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:35',
            'kerja_terakhir' => 'nullable|string|max:150',
            'pengalaman_kerja' => 'nullable|array',
            'medical_check' => 'nullable|boolean',
            'no_paspor' => 'nullable|string|max:60',
            'tgl_keluar_paspor' => 'nullable|date',
            'tempat_keluar_paspor' => 'nullable|string|max:100',
            'tgl_expired_paspor' => 'nullable|date',
            'pendidikan_terakhir' => 'nullable|string|max:80',
            'bahasa_indonesia_tulis' => 'nullable|string|max:30',
            'bahasa_indonesia_cakap' => 'nullable|string|max:30',
            'bahasa_inggris_tulis' => 'nullable|string|max:30',
            'bahasa_inggris_cakap' => 'nullable|string|max:30',
            'bahasa_mandarin_tulis' => 'nullable|string|max:30',
            'bahasa_mandarin_cakap' => 'nullable|string|max:30',
            'warna_kulit' => 'nullable|in:Dark,Tanned,Fair',
            'work_preferences' => 'nullable|array',
            'skills' => 'nullable|string|max:1000',
            'sim' => 'nullable|array',
            'expected_salary' => 'nullable|string|max:60',
            'total_deduction' => 'nullable|string|max:60',
            'catatan_salary' => 'nullable|string|max:300',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'foto_passport' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'foto_sim' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoRel = \App\Services\ImageUploadService::storeOptimized($request->file('foto'), 'public', 'pekerja', 1000, 82);
            $fotoPath = '/uploads/' . $fotoRel;
        }

        $fotoPassportPath = $request->hasFile('foto_passport')
            ? \App\Services\ImageUploadService::storeOptimized($request->file('foto_passport'), 'local', 'private/pekerja', 1400, 82)
            : null;

        $fotoSimPath = $request->hasFile('foto_sim')
            ? \App\Services\ImageUploadService::storeOptimized($request->file('foto_sim'), 'local', 'private/pekerja', 1400, 82)
            : null;

        $umur = $validated['umur'] ?? null;
        if (!$umur && !empty($validated['tanggal_lahir'])) {
            $umur = Carbon::parse($validated['tanggal_lahir'])->age;
        }

        $prefix = strtoupper($link->country->iso_code);
        do {
            $kodePekerja = $prefix . '-' . strtoupper(Str::random(5));
        } while (Pekerja::withTrashed()->where('kode_pekerja', $kodePekerja)->exists());

        $pekerja = Pekerja::create([
            'lowongan_id' => $validated['lowongan_id'],
            'country_id' => $link->country_id,
            'source' => 'country_link',
            'biodata_link_id' => $link->id,
            'kode_pekerja' => $kodePekerja,
            'nama' => $validated['nama'],
            'tempat_lahir' => !empty($validated['tempat_lahir']) ? $validated['tempat_lahir'] : '-',
            'tanggal_lahir' => !empty($validated['tanggal_lahir']) ? $validated['tanggal_lahir'] : '2000-01-01',
            'umur' => $umur,
            'jenis_kelamin' => strtolower($validated['jenis_kelamin']) === 'laki-laki' ? 'Laki-Laki' : 'Perempuan',
            'status_perkawinan' => !empty($validated['status_perkawinan']) ? $validated['status_perkawinan'] : 'Single',
            'tinggi_badan' => $validated['tinggi_badan'] ?? null,
            'berat_badan' => $validated['berat_badan'] ?? null,
            'jumlah_anak' => $validated['jumlah_anak'] ?? null,
            'umur_anak_laki' => $validated['umur_anak_laki'] ?? null,
            'umur_anak_perempuan' => $validated['umur_anak_perempuan'] ?? null,
            'umur_saudara_laki' => $validated['umur_saudara_laki'] ?? null,
            'umur_saudara_perempuan' => $validated['umur_saudara_perempuan'] ?? null,
            'anak_ke' => $validated['anak_ke'] ?? null,
            'suku' => $validated['suku'] ?? null,
            'agama' => !empty($validated['agama']) ? $validated['agama'] : 'Islam',
            'warganegara' => $link->country->name,
            'nama_pasangan' => $validated['nama_pasangan'] ?? null,
            'umur_pasangan' => $validated['umur_pasangan'] ?? null,
            'nama_ayah' => $validated['nama_ayah'] ?? null,
            'umur_ayah' => $validated['umur_ayah'] ?? null,
            'nama_ibu' => $validated['nama_ibu'] ?? null,
            'umur_ibu' => $validated['umur_ibu'] ?? null,
            'alamat' => !empty($validated['alamat']) ? $validated['alamat'] : '-',
            'phone' => $validated['phone'] ?? null,
            'kerja_terakhir' => $validated['kerja_terakhir'] ?? null,
            'pengalaman_kerja' => $validated['pengalaman_kerja'] ?? [],
            'medical_check' => (bool) ($validated['medical_check'] ?? false),
            'no_paspor' => $validated['no_paspor'] ?? null,
            'tgl_keluar_paspor' => $validated['tgl_keluar_paspor'] ?? null,
            'tempat_keluar_paspor' => $validated['tempat_keluar_paspor'] ?? null,
            'tgl_expired_paspor' => $validated['tgl_expired_paspor'] ?? null,
            'pendidikan_terakhir' => $validated['pendidikan_terakhir'] ?? null,
            'bahasa_indonesia_tulis' => !empty($validated['bahasa_indonesia_tulis']) ? $validated['bahasa_indonesia_tulis'] : 'GOOD',
            'bahasa_indonesia_cakap' => !empty($validated['bahasa_indonesia_cakap']) ? $validated['bahasa_indonesia_cakap'] : 'GOOD',
            'bahasa_inggris_tulis' => !empty($validated['bahasa_inggris_tulis']) ? $validated['bahasa_inggris_tulis'] : '-',
            'bahasa_inggris_cakap' => !empty($validated['bahasa_inggris_cakap']) ? $validated['bahasa_inggris_cakap'] : '-',
            'bahasa_mandarin_tulis' => !empty($validated['bahasa_mandarin_tulis']) ? $validated['bahasa_mandarin_tulis'] : '-',
            'bahasa_mandarin_cakap' => !empty($validated['bahasa_mandarin_cakap']) ? $validated['bahasa_mandarin_cakap'] : '-',
            'warna_kulit' => !empty($validated['warna_kulit']) ? $validated['warna_kulit'] : 'Tanned',
            'work_preferences' => $validated['work_preferences'] ?? [],
            'skills' => isset($validated['skills']) && trim($validated['skills']) !== '' ? trim($validated['skills']) : null,
            'sim' => $validated['sim'] ?? [],
            'expected_salary' => !empty($validated['expected_salary']) ? $validated['expected_salary'] : '$450 PER MONTH',
            'total_deduction' => !empty($validated['total_deduction']) ? $validated['total_deduction'] : '$1,200 PER ENTRY',
            'catatan_salary' => $validated['catatan_salary'] ?? null,
            'foto' => $fotoPath,
            'foto_passport' => $fotoPassportPath,
            'foto_sim' => $fotoSimPath,
            'status' => 'tersedia',
            'tanggal_masuk' => now()->toDateString(),
        ]);

        $link->increment('submissions_count');
        $link->update(['last_used_at' => now()]);

        ActivityLog::create([
            'actor_type' => 'country_link',
            'actor_id' => $link->id,
            'action' => 'biodata_submitted',
            'subject_type' => Pekerja::class,
            'subject_id' => $pekerja->id,
            'meta' => ['country' => $link->country->name, 'kode_pekerja' => $kodePekerja],
        ]);

        $pdfUrl = URL::temporarySignedRoute(
            'biodata.public.pdf',
            now()->addHours(2),
            ['token' => $token, 'pekerja' => $pekerja->id]
        );

        return response()->json([
            'success' => true,
            'pekerja_id' => $pekerja->id,
            'kode_pekerja' => $pekerja->kode_pekerja,
            'pdf_url' => $pdfUrl,
        ]);
    }

    public function downloadPdf(string $token, $pekerjaId)
    {
        $link = BiodataLink::where('token', $token)->firstOrFail();
        $pekerja = Pekerja::with('lowongan')
            ->where('biodata_link_id', $link->id)
            ->findOrFail($pekerjaId);

        $pdf = PdfCvService::generate($pekerja);

        $filename = 'CV-Arafaire-' . preg_replace('/[^A-Za-z0-9\-]/', '_', $pekerja->nama) . '.pdf';
        return $pdf->download($filename);
    }
}
