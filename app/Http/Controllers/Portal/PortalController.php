<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ClientAccount;
use App\Models\Country;
use App\Models\Lowongan;
use App\Models\Pekerja;
use App\Services\PdfCvService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PortalController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->guard('web')->user();
        $account = ClientAccount::with(['selections' => function ($q) {
                $q->where('status', '!=', 'cancelled')->with('pekerja.lowongan');
            }])
            ->where('user_id', $user->id)
            ->latest('id')
            ->firstOrFail();

        $query = Pekerja::with(['lowongan', 'country'])
            ->whereIn('status', ['tersedia', 'dipesan'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode_pekerja', 'like', "%{$search}%")
                    ->orWhere('kerja_terakhir', 'like', "%{$search}%");
            });
        }

        if ($request->filled('country_id')) {
            $countryId = (int) $request->country_id;
            $selectedCountry = Country::find($countryId);
            $query->where(function ($q) use ($countryId, $selectedCountry) {
                $q->where('country_id', $countryId);
                if ($selectedCountry && strtolower($selectedCountry->name) === 'indonesia') {
                    $q->orWhere(function ($q2) {
                        $q2->whereNull('country_id')
                            ->where('warganegara', 'Indonesia');
                    });
                }
            });
        }

        if ($request->filled('lowongan_id')) {
            $query->where('lowongan_id', $request->lowongan_id);
        }

        if ($request->filled('agama')) {
            $query->where('agama', $request->agama);
        }

        if ($request->filled('pendidikan')) {
            $query->where('pendidikan_terakhir', 'like', "%{$request->pendidikan}%");
        }

        if ($request->filled('age_range')) {
            if ($request->age_range === '18-25') {
                $query->whereBetween('umur', [18, 25]);
            } elseif ($request->age_range === '26-35') {
                $query->whereBetween('umur', [26, 35]);
            } elseif ($request->age_range === '36+') {
                $query->where('umur', '>=', 36);
            }
        }

        if ($request->filled('pengalaman')) {
            $exp = $request->pengalaman;
            $query->where(function ($q) use ($exp) {
                $q->where('kerja_terakhir', 'like', "%{$exp}%")
                    ->orWhere('pengalaman_kerja', 'like', "%{$exp}%");
            });
        }

        $pekerja = $query->paginate(12)->withQueryString();

        return Inertia::render('Portal/Index', [
            'pekerja' => $pekerja,
            'countries' => Country::where('is_active', true)->orderBy('name')->get(['id', 'name', 'iso_code']),
            'lowonganList' => Lowongan::where('status', 'buka')
                ->orWhereHas('pekerjaTersedia')
                ->orderBy('posisi')
                ->get(['id', 'posisi']),
            'selections' => $account->selections,
            'account' => [
                'username' => $user->username,
                'nama' => $user->nama,
                'status' => $account->status,
                'valid_days' => $account->valid_days,
                'first_login_at' => $account->first_login_at,
                'expires_at' => $account->expires_at,
            ],
            'filters' => $request->only(['search', 'country_id', 'lowongan_id', 'agama', 'pendidikan', 'age_range', 'pengalaman']),
        ]);
    }

    public function show($id)
    {
        $user = auth()->guard('web')->user();
        $account = ClientAccount::with(['selections' => function ($q) {
                $q->where('status', '!=', 'cancelled');
            }])
            ->where('user_id', $user->id)
            ->latest('id')
            ->firstOrFail();

        $pekerja = Pekerja::with(['lowongan', 'country'])
            ->whereIn('status', ['tersedia', 'dipesan'])
            ->findOrFail($id);

        return Inertia::render('Portal/Show', [
            'pekerja' => $pekerja,
            'account' => [
                'username' => $user->username,
                'nama' => $user->nama,
                'expires_at' => $account->expires_at,
            ],
            'selectedIds' => $account->selections->pluck('pekerja_id')->all(),
            'selectionCount' => $account->selections->count(),
            'selection' => $account->selections->firstWhere('pekerja_id', $pekerja->id),
        ]);
    }

    public function downloadPdf($id)
    {
        $pekerja = Pekerja::with('lowongan')
            ->whereIn('status', ['tersedia', 'dipesan'])
            ->findOrFail($id);

        $pdf = PdfCvService::generate($pekerja);

        $filename = 'Biodata-' . preg_replace('/[^A-Za-z0-9\-]/', '_', $pekerja->nama) . '.pdf';
        return $pdf->stream($filename);
    }
}
