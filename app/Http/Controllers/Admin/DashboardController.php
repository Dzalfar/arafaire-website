<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Carbon\Carbon;
use Inertia\Inertia;
use App\Models\Pekerja;
use App\Models\Lowongan;
use App\Models\Pemesanan;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $totalPekerja = Pekerja::count();
        $pekerjaTersedia = Pekerja::where('status', 'tersedia')->count();
        $pekerjaDiterima = Pekerja::where('status', 'diterima')->count();
        $totalLowongan = Lowongan::where('status', 'buka')->count();
        $totalPesananMajikan = Pemesanan::count();

        $masukHariIni = Pekerja::whereDate('tanggal_masuk', today())->count();
        $diterimaHariIni = Pekerja::where('status', 'diterima')->whereDate('tanggal_diterima', today())->count();

        $masukBulanIni = Pekerja::whereMonth('tanggal_masuk', now()->month)->whereYear('tanggal_masuk', now()->year)->count();
        $diterimaBulanIni = Pekerja::where('status', 'diterima')->whereMonth('tanggal_diterima', now()->month)->whereYear('tanggal_diterima', now()->year)->count();

        $masukTahunIni = Pekerja::whereYear('tanggal_masuk', now()->year)->count();
        $diterimaTahunIni = Pekerja::where('status', 'diterima')->whereYear('tanggal_diterima', now()->year)->count();

        $stats = [
            [
                'label' => 'Total Biodata Pekerja',
                'value' => $totalPekerja,
                'color' => '#134b5f',
            ],
            [
                'label' => 'Available Workers',
                'value' => $pekerjaTersedia,
                'color' => '#409eff',
            ],
            [
                'label' => 'Placed Workers',
                'value' => $pekerjaDiterima,
                'color' => '#67c23a',
            ],
            [
                'label' => 'Active Jobs / Vacancies',
                'value' => $totalLowongan,
                'color' => '#e6a23c',
            ],
            [
                'label' => 'Joined This Month',
                'value' => $masukBulanIni,
                'color' => '#9b59b6',
            ],
            [
                'label' => 'Placed This Month',
                'value' => $diterimaBulanIni,
                'color' => '#2ecc71',
            ],
        ];

        $recentPekerja = Pekerja::with('lowongan')->latest()->limit(6)->get();
        $recentPemesanan = Pemesanan::with(['pekerja', 'lowongan'])->latest()->limit(6)->get();

        // Monthly chart data (Masuk vs Diterima) for current year in 2 aggregate queries
        $currentYear = now()->year;
        $masukByMonth = Pekerja::selectRaw('MONTH(tanggal_masuk) as month, COUNT(*) as total')
            ->whereYear('tanggal_masuk', $currentYear)
            ->groupByRaw('MONTH(tanggal_masuk)')
            ->pluck('total', 'month');

        $diterimaByMonth = Pekerja::selectRaw('MONTH(tanggal_diterima) as month, COUNT(*) as total')
            ->where('status', 'diterima')
            ->whereYear('tanggal_diterima', $currentYear)
            ->groupByRaw('MONTH(tanggal_diterima)')
            ->pluck('total', 'month');

        $monthlyMasuk = [];
        $monthlyDiterima = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyMasuk[] = (int) ($masukByMonth[$m] ?? 0);
            $monthlyDiterima[] = (int) ($diterimaByMonth[$m] ?? 0);
        }

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'periodStats' => [
                'hari_ini' => ['masuk' => $masukHariIni, 'diterima' => $diterimaHariIni],
                'bulan_ini' => ['masuk' => $masukBulanIni, 'diterima' => $diterimaBulanIni],
                'tahun_ini' => ['masuk' => $masukTahunIni, 'diterima' => $diterimaTahunIni],
            ],
            'recentPekerja' => $recentPekerja,
            'recentPemesanan' => $recentPemesanan,
            'chartData' => [
                'masuk' => $monthlyMasuk,
                'diterima' => $monthlyDiterima,
            ],
        ]);
    }
}
