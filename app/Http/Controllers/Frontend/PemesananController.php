<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Pemesanan;
use App\Models\Pekerja;
use App\Services\WhatsappLinkService;

class PemesananController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pekerja_id' => 'required|exists:pekerja,id',
            'nama_majikan' => 'required|string|max:255',
            'no_wa_majikan' => 'required|string|max:30',
            'alamat_majikan' => 'required|string',
            'catatan' => 'nullable|string',
        ], [
            'nama_majikan.required' => 'Nama lengkap Anda wajib diisi!',
            'no_wa_majikan.required' => 'Nomor WhatsApp/HP wajib diisi!',
            'alamat_majikan.required' => 'Alamat domisili wajib diisi!',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $pekerja = Pekerja::with('lowongan')->findOrFail($request->pekerja_id);

        if (!in_array($pekerja->status, ['tersedia', 'dipesan'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Maaf, calon pekerja ini sudah tidak tersedia (sudah diterima majikan lain).',
            ], 422);
        }

        $pemesanan = Pemesanan::create([
            'pekerja_id' => $pekerja->id,
            'lowongan_id' => $pekerja->lowongan_id,
            'nama_majikan' => $request->nama_majikan,
            'no_wa_majikan' => $request->no_wa_majikan,
            'alamat_majikan' => $request->alamat_majikan,
            'catatan' => $request->catatan,
            'status' => 'pending',
        ]);

        $noWaAdmin = WhatsappLinkService::bruneiAdminNumber();

        $posisiJob = $pekerja->lowongan ? $pekerja->lowongan->posisi : '-';

        $pesan = "Halo Admin *ARAFAIRE*,\n"
            . "Saya tertarik memilih/memesan calon pekerja berikut:\n\n"
            . "*DATA CALON PEKERJA*\n"
            . "• Nama Pekerja : *{$pekerja->nama}*\n"
            . "• Kode Biodata : *{$pekerja->kode_pekerja}*\n"
            . "• Kategori Job : *{$posisiJob}*\n"
            . "• Asal / Umur : {$pekerja->tempat_lahir} ({$pekerja->umur_hitung} Tahun)\n\n"
            . "*DATA MAJIKAN (PEMESAN)*\n"
            . "• Nama Majikan : *{$request->nama_majikan}*\n"
            . "• No. HP / WA : {$request->no_wa_majikan}\n"
            . "• Alamat : {$request->alamat_majikan}\n"
            . "• Catatan : " . ($request->catatan ?: '-') . "\n\n"
            . "Mohon informasi lebih lanjut. Terima kasih.";

        $waUrl = "https://wa.me/{$noWaAdmin}?text=" . urlencode($pesan);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan berhasil dikirim! Mengarahkan ke WhatsApp Admin...',
            'wa_url' => $waUrl,
            'data' => $pemesanan,
        ]);
    }
}

