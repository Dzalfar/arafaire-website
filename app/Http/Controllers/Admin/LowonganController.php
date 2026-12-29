<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Lowongan;

class LowonganController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        return Inertia::render('Lowongan/Index');
    }

    public function create(Request $request)
    {
        return Inertia::render('Lowongan/Form', [
            'editMode' => false,
            'value' => null
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'posisi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];

        $pesan = [
            'posisi.required' => 'Nama Job / Posisi Wajib Diisi (Contoh: ART, Waiters, Supir)!',
            'deskripsi.required' => 'Deskripsi Job Wajib Diisi!',
        ];

        $validator = Validator::make($request->all(), $rules, $pesan);
        if ($validator->fails()) {
            return back()->withErrors($validator->errors());
        }

        DB::beginTransaction();
        try {
            $data = new Lowongan();
            $data->perusahaan = $request->perusahaan ?: 'Arafaire Employment Agency';
            $data->posisi = $request->posisi;
            $data->skill = $request->skill ?: '-';
            $data->deskripsi = $request->deskripsi;
            $data->kuota = $request->kuota ?: 10;
            $data->lokasi = $request->lokasi ?: 'Indonesia & Luar Negeri';
            $data->status = $request->status ?: 'buka';

            if ($request->hasFile('foto')) {
                $ext = $request->file('foto')->extension() ?: 'jpg';
                $fotoDir = 'lowongan/' . Str::random(32) . '.' . $ext;
                Storage::disk('public')->put($fotoDir, fopen($request->file('foto'), 'r+'));
                $data->foto = '/uploads/' . $fotoDir;
            }
            $data->save();

            DB::commit();
            return redirect()->route('admin.lowongan.index')->with('success', 'Job berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $data = Lowongan::withCount(['pekerja', 'pekerjaTersedia'])->findOrFail($id);

        return Inertia::render('Lowongan/Show', [
            'data' => $data,
        ]);
    }

    public function edit($id)
    {
        $data = Lowongan::findOrFail($id);

        return Inertia::render('Lowongan/Form', [
            'editMode' => true,
            'value' => $data
        ]);
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'posisi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status' => 'nullable|in:buka,tutup',
        ];

        if ($request->hasFile('foto')) {
            $rules['foto'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048';
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator->errors());
        }

        DB::beginTransaction();
        try {
            $data = Lowongan::findOrFail($id);
            $data->perusahaan = $request->perusahaan ?: 'Arafaire Employment Agency';
            $data->posisi = $request->posisi;
            $data->skill = $request->skill ?: '-';
            $data->deskripsi = $request->deskripsi;
            $data->kuota = $request->kuota ?: 10;
            $data->lokasi = $request->lokasi ?: 'Indonesia & Luar Negeri';
            if ($request->status) {
                $data->status = $request->status;
            }

            if ($request->hasFile('foto')) {
                $ext = $request->file('foto')->extension() ?: 'jpg';
                $fotoDir = 'lowongan/' . Str::random(32) . '.' . $ext;
                Storage::disk('public')->put($fotoDir, fopen($request->file('foto'), 'r+'));
                $data->foto = '/uploads/' . $fotoDir;
            }
            $data->save();

            DB::commit();
            return redirect()->route('admin.lowongan.index')->with('success', 'Job berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:buka,tutup',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid status.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = Lowongan::findOrFail($id);
        $data->status = $request->status;
        $data->save();

        return response()->json([
            'success' => true,
            'status' => $data->status,
            'message' => $data->status === 'buka'
                ? 'Job set to Open (visible on website).'
                : 'Job set to Closed (hidden from website).',
        ]);
    }

    public function destroy($id)
    {
        $pekerjaCount = \App\Models\Pekerja::withTrashed()->where('lowongan_id', $id)->count();
        if ($pekerjaCount > 0) {
            return redirect()->route('admin.lowongan.index')->withErrors([
                'error' => "Cannot delete this job because {$pekerjaCount} worker biodata record(s) are still linked to it. Set its status to Closed or reassign those workers first.",
            ]);
        }

        DB::beginTransaction();
        try {
            $hapus_db = Lowongan::destroy($id);
            DB::commit();
            return redirect()->route('admin.lowongan.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('admin.lowongan.index')->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function data(Request $request)
    {
        $allowedSorts = ['id', 'posisi', 'lokasi', 'status', 'created_at'];
        $sort = in_array($request->sort, $allowedSorts, true) ? $request->sort : 'id';
        $sortDir = strtolower((string) $request->sortDir) === 'asc' ? 'asc' : 'desc';
        $limit = min(100, max(1, (int) ($request->limit ?: 25)));

        $data = Lowongan::withCount(['pekerja', 'pekerjaTersedia'])
            ->when($request->q, function ($query, $search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('posisi', 'LIKE', '%' . $search . '%')
                        ->orWhere('perusahaan', 'LIKE', '%' . $search . '%')
                        ->orWhere('lokasi', 'LIKE', '%' . $search . '%')
                        ->orWhere('skill', 'LIKE', '%' . $search . '%');
                });
            })
            ->orderBy($sort, $sortDir)
            ->paginate($limit);

        return response()->json($data);
    }
}
