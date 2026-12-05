<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Pemesanan;
use App\Models\Pekerja;

class PemesananController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        return Inertia::render('Pemesanan/Index');
    }

    public function data(Request $request)
    {
        $allowedSorts = ['id', 'nama_majikan', 'status', 'created_at'];
        $sort = in_array($request->sort, $allowedSorts, true) ? $request->sort : 'id';
        $sortDir = strtolower((string) $request->sortDir) === 'asc' ? 'asc' : 'desc';
        $limit = min(100, max(1, (int) ($request->limit ?: 25)));

        $query = Pemesanan::with(['pekerja', 'lowongan'])
            ->when($request->q, function ($q, $search) {
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('nama_majikan', 'LIKE', '%' . $search . '%')
                        ->orWhere('no_wa_majikan', 'LIKE', '%' . $search . '%')
                        ->orWhere('alamat_majikan', 'LIKE', '%' . $search . '%')
                        ->orWhereHas('pekerja', function ($sub) use ($search) {
                            $sub->where('nama', 'LIKE', '%' . $search . '%')
                                ->orWhere('kode_pekerja', 'LIKE', '%' . $search . '%');
                        });
                });
            })
            ->when($request->status && $request->status !== 'all', function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->orderBy($sort, $sortDir)
            ->paginate($limit);

        $summary = [
            'total' => Pemesanan::count(),
            'pending' => Pemesanan::where('status', 'pending')->count(),
            'dihubungi' => Pemesanan::where('status', 'dihubungi')->count(),
            'diterima' => Pemesanan::where('status', 'diterima')->count(),
            'batal' => Pemesanan::where('status', 'batal')->count(),
        ];

        $result = $query->toArray();
        $result['summary'] = $summary;

        return response()->json($result);
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,dihubungi,diterima,batal',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Status tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();
        try {
            $pemesanan = Pemesanan::findOrFail($id);
            $pekerja = $pemesanan->pekerja_id
                ? Pekerja::where('id', $pemesanan->pekerja_id)->lockForUpdate()->first()
                : null;

            if ($request->status === 'diterima') {
                if ($pekerja && $pekerja->status === 'diterima' && $pemesanan->status !== 'diterima') {
                    DB::rollback();
                    return response()->json([
                        'success' => false,
                        'message' => "Pekerja {$pekerja->nama} sudah berstatus DITERIMA" . ($pekerja->nama_majikan ? " (oleh majikan: {$pekerja->nama_majikan})" : '') . '. Tidak dapat menerima ulang pada pesanan lain.',
                    ], 422);
                }

                $pemesanan->status = 'diterima';
                $pemesanan->save();

                if ($pekerja) {
                    $pekerja->update([
                        'status' => 'diterima',
                        'tanggal_diterima' => $request->tanggal_diterima ?: now()->toDateString(),
                        'nama_majikan' => $pemesanan->nama_majikan,
                    ]);

                    // Tutup pesanan lain yang masih aktif untuk pekerja yang sama
                    Pemesanan::where('pekerja_id', $pekerja->id)
                        ->where('id', '!=', $pemesanan->id)
                        ->whereIn('status', ['pending', 'dihubungi'])
                        ->update(['status' => 'batal']);
                }
            } elseif ($request->status === 'dihubungi') {
                if ($pekerja && $pekerja->status === 'diterima') {
                    DB::rollback();
                    return response()->json([
                        'success' => false,
                        'message' => "Pekerja {$pekerja->nama} sudah berstatus DITERIMA, tidak dapat diubah ke Sedang Diproses.",
                    ], 422);
                }

                $pemesanan->status = 'dihubungi';
                $pemesanan->save();

                if ($pekerja && $pekerja->status === 'tersedia') {
                    $pekerja->update(['status' => 'dipesan']);
                }
            } elseif ($request->status === 'batal') {
                $previousStatus = $pemesanan->status;
                $pemesanan->status = 'batal';
                $pemesanan->save();

                if ($pekerja) {
                    if ($previousStatus === 'diterima' && $pekerja->status === 'diterima') {
                        $pekerja->update([
                            'status' => 'tersedia',
                            'tanggal_diterima' => null,
                            'nama_majikan' => null,
                        ]);
                    } elseif ($pekerja->status === 'dipesan') {
                        $hasOtherActive = Pemesanan::where('pekerja_id', $pekerja->id)
                            ->where('id', '!=', $pemesanan->id)
                            ->where('status', 'dihubungi')
                            ->exists();
                        if (!$hasOtherActive) {
                            $pekerja->update(['status' => 'tersedia']);
                        }
                    }
                }
            } else {
                $pemesanan->status = $request->status;
                $pemesanan->save();
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Status pesanan & ketersediaan pekerja berhasil diperbarui!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        Pemesanan::destroy($id);
        return response()->json(['success' => true]);
    }
}

