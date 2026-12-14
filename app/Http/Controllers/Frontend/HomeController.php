<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use App\Models\Lowongan;
use App\Models\Pekerja;

class HomeController extends Controller
{
    public function index()
    {
        $banner = [
            '/images/banner/Agafia-Adda-Mandiri.jpg',
            '/images/banner/Agafia-Adda-Mandiri-PT-1.jpg'
        ];

        try {
            $jobs = Lowongan::where('status', 'buka')
                ->withCount(['pekerjaTersedia'])
                ->latest()
                ->get();
        } catch (\Throwable $e) {
            $jobs = collect();
        }

        return Inertia::render('Home', [
            'banner' => $banner,
            'jobs' => $jobs,
            'pekerjaTerbaru' => [],
        ]);
    }

    public function lowongan()
    {
        try {
            $data = Lowongan::where('status', 'buka')
                ->withCount(['pekerjaTersedia'])
                ->latest()
                ->get();
        } catch (\Throwable $e) {
            $data = collect();
        }

        return Inertia::render('Lowongan', [
            'data' => $data
        ]);
    }

    public function lowonganDetail($id)
    {
        return redirect()->route('portal.login');
    }

    public function pekerjaDetail($id)
    {
        return redirect()->route('portal.login');
    }

    public function panduan()
    {
        return Inertia::render('Panduan');
    }
}
