<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Carbon\Carbon;
use App\Models\Pekerja;
use App\Models\Lowongan;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $lowonganList = Lowongan::orderBy('posisi', 'asc')->get(['id', 'posisi']);
        return Inertia::render('Laporan/Index', [
            'lowonganList' => $lowonganList,
        ]);
    }

    private function buildReportQuery(Request $request)
    {
        $jenis = $request->input('jenis', 'semua'); // semua, masuk, diterima
        $periode = $request->input('periode', 'bulanan'); // harian, bulanan, tahunan, semua
        $tanggal = $request->input('tanggal', now()->toDateString());
        $bulan = $request->input('bulan', (int) date('m'));
        $tahun = $request->input('tahun', (int) date('Y'));
        $lowonganId = $request->input('lowongan_id');

        $query = Pekerja::with(['lowongan']);

        if ($lowonganId) {
            $query->where('lowongan_id', $lowonganId);
        }

        // Tentukan kolom tanggal acuan berdasarkan jenis laporan
        if ($jenis === 'diterima') {
            $query->where('status', 'diterima');
            $dateCol = 'tanggal_diterima';
        } elseif ($jenis === 'masuk') {
            $dateCol = 'tanggal_masuk';
        } else {
            $dateCol = 'tanggal_masuk';
        }

        if ($periode === 'harian' && $tanggal) {
            if ($jenis === 'diterima') {
                $query->where(function ($q) use ($tanggal) {
                    $q->whereDate('tanggal_diterima', $tanggal)
                      ->orWhere(function ($sub) use ($tanggal) {
                          $sub->whereNull('tanggal_diterima')->whereDate('updated_at', $tanggal);
                      });
                });
            } else {
                $query->whereDate($dateCol, $tanggal);
            }
        } elseif ($periode === 'bulanan') {
            if ($jenis === 'diterima') {
                $query->where(function ($q) use ($bulan, $tahun) {
                    $q->where(function ($s) use ($bulan, $tahun) {
                        $s->whereMonth('tanggal_diterima', $bulan)->whereYear('tanggal_diterima', $tahun);
                    })->orWhere(function ($s) use ($bulan, $tahun) {
                        $s->whereNull('tanggal_diterima')->whereMonth('updated_at', $bulan)->whereYear('updated_at', $tahun);
                    });
                });
            } else {
                $query->whereMonth($dateCol, $bulan)->whereYear($dateCol, $tahun);
            }
        } elseif ($periode === 'tahunan') {
            if ($jenis === 'diterima') {
                $query->where(function ($q) use ($tahun) {
                    $q->whereYear('tanggal_diterima', $tahun)
                      ->orWhere(function ($s) use ($tahun) {
                          $s->whereNull('tanggal_diterima')->whereYear('updated_at', $tahun);
                      });
                });
            } else {
                $query->whereYear($dateCol, $tahun);
            }
        }

        return $query->orderBy('tanggal_masuk', 'desc')->orderBy('id', 'desc');
    }

    private function getPeriodLabel(Request $request)
    {
        $periode = $request->input('periode', 'bulanan');
        $tanggal = $request->input('tanggal', now()->toDateString());
        $bulan = (int) $request->input('bulan', date('m'));
        $tahun = (int) $request->input('tahun', date('Y'));

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        if ($periode === 'harian') {
            try {
                $parsed = !empty($tanggal) ? Carbon::parse($tanggal) : now();
            } catch (\Throwable $e) {
                $parsed = now();
            }
            return 'Harian: ' . $parsed->format('d/m/Y');
        } elseif ($periode === 'bulanan') {
            return 'Bulanan: ' . ($namaBulan[$bulan] ?? $bulan) . ' ' . $tahun;
        } elseif ($periode === 'tahunan') {
            return 'Tahunan: Tahun ' . $tahun;
        }
        return 'Semua Periode';
    }

    public function data(Request $request)
    {
        $query = $this->buildReportQuery($request);
        $allItems = (clone $query)->get();

        $summary = [
            'total_data' => $allItems->count(),
            'total_masuk' => $allItems->count(),
            'total_tersedia' => $allItems->where('status', 'tersedia')->count(),
            'total_diterima' => $allItems->where('status', 'diterima')->count(),
            'periode_label' => $this->getPeriodLabel($request),
        ];

        $limit = min(100, max(1, (int) $request->input('limit', 25)));
        $paginated = $query->paginate($limit);

        return response()->json([
            'summary' => $summary,
            'table' => $paginated,
        ]);
    }

    /**
     * Export Laporan ke Excel (.xls)
     */
    public function exportExcel(Request $request)
    {
        $data = $this->buildReportQuery($request)->get();
        $periodeLabel = $this->getPeriodLabel($request);
        $jenis = $request->input('jenis', 'semua');
        $jenisLabel = $jenis === 'diterima' ? 'PEKERJA SUDAH DITERIMA' : ($jenis === 'masuk' ? 'PEKERJA MASUK' : 'PEKERJA MASUK & DITERIMA');

        $filename = 'Laporan_Arafaire_' . ucfirst($jenis) . '_' . date('Y-m-d_H-i-s') . '.xls';

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ];

        $html = view('pdf.laporan-excel', [
            'data' => $data,
            'periodeLabel' => $periodeLabel,
            'jenisLabel' => $jenisLabel,
        ])->render();

        return response($html, 200, $headers);
    }

    /**
     * Export Laporan ke PDF
     */
    public function exportPdf(Request $request)
    {
        $data = $this->buildReportQuery($request)->get();
        $periodeLabel = $this->getPeriodLabel($request);
        $jenis = $request->input('jenis', 'semua');
        $jenisLabel = $jenis === 'diterima' ? 'LAPORAN PEKERJA SUDAH DITERIMA' : ($jenis === 'masuk' ? 'LAPORAN PEKERJA MASUK' : 'LAPORAN PENDATAAN PEKERJA MASUK & DITERIMA');

        $pdf = Pdf::loadView('pdf.laporan-pekerja', [
            'data' => $data,
            'periodeLabel' => $periodeLabel,
            'jenisLabel' => $jenisLabel,
            'tanggalCetak' => now()->format('d/m/Y H:i'),
        ]);

        $pdf->setPaper('A4', 'landscape');
        $filename = 'Laporan_Arafaire_' . ucfirst($jenis) . '_' . date('Y-m-d_H-i-s') . '.pdf';

        return $pdf->download($filename);
    }
}

