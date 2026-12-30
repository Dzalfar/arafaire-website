<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::namespace('Frontend')->group(function () {

    // Company Profile & Public Routes (No User Login)
    Route::get('/', 'HomeController@index')->name('home');

    Route::get('/tentang-kami', function () {
        return Inertia::render('Tentang');
    })->name('tentang');

    Route::get('/layanan', function () {
        return Inertia::render('Layanan');
    })->name('layanan');

    Route::get('/layanan/{slug}', function (string $slug) {
        $categories = \App\Support\SiteMetadata::serviceCategories();
        if (!isset($categories[$slug])) {
            abort(404);
        }
        return Inertia::render('ServiceDetail', [
            'service' => $categories[$slug],
            'otherServices' => array_values(array_filter(
                $categories,
                fn ($item) => $item['slug'] !== $slug
            )),
        ]);
    })->whereIn('slug', ['domestic-helpers', 'caregivers', 'drivers', 'hospitality-staff'])->name('layanan.detail');

    Route::get('/panduan', 'HomeController@panduan')->name('panduan');

    Route::get('/terms', function () {
        return Inertia::render('Terms');
    })->name('terms');

    Route::get('/privacy', function () {
        return Inertia::render('Privacy');
    })->name('privacy');

    // Job / Lowongan & Katalog Calon Pekerja
    Route::get('/lowongan', 'HomeController@lowongan')->name('lowongan');
    Route::get('/lowongan/{id}', 'HomeController@lowonganDetail')->name('lowongan.detail');
    Route::get('/pekerja/{id}', 'HomeController@pekerjaDetail')->name('pekerja.detail');

    // Form Sederhana Majikan -> Direct WhatsApp Admin
    Route::post('/pemesanan/store', 'PemesananController@store')->middleware('throttle:10,1')->name('pemesanan.store');
});

// Public Client Enquiry (PRD Tahap 3)
Route::get('/enquiry', 'PublicEnquiryController@create')->name('enquiry.create');
Route::post('/enquiry', 'PublicEnquiryController@store')->middleware('throttle:5,1')->name('enquiry.store');

// Agent-Readiness Discovery Endpoints
Route::get('/sitemap.xml', 'AgentReadinessController@sitemap')->name('sitemap');
Route::get('/llms.txt', 'AgentReadinessController@llmsTxt')->name('llms.txt');
Route::get('/.well-known/mcp/server-card.json', 'AgentReadinessController@mcpServerCard')->name('mcp.server-card');

// Country Biodata Public Wizard (PRD Tahap 5)
Route::get('/biodata', function () {
    return Inertia::render('Public/CountryBiodata', [
        'invalid' => true,
        'link' => null,
        'lowonganList' => [],
    ]);
})->name('biodata.public.invalid');
Route::get('/biodata/{token}', 'CountryBiodataController@show')->name('biodata.public.show');
Route::post('/biodata/{token}', 'CountryBiodataController@store')->middleware('throttle:10,1')->name('biodata.public.store');
Route::get('/biodata/{token}/pdf/{pekerja}', 'CountryBiodataController@downloadPdf')->middleware('signed')->name('biodata.public.pdf');

// Client Portal (PRD Tahap 4)
Route::prefix('portal')->namespace('Portal')->name('portal.')->group(function () {
    Route::get('/login', 'PortalAuthController@showLogin')->name('login');
    Route::post('/login', 'PortalAuthController@login')->middleware('throttle:10,1')->name('login.submit');

    Route::middleware(['auth:web', 'client.active'])->group(function () {
        Route::post('/logout', 'PortalAuthController@logout')->name('logout');
        Route::get('/', 'PortalController@index')->name('index');
        Route::get('/pekerja/{id}', 'PortalController@show')->name('pekerja.show');
        Route::get('/pekerja/{id}/pdf', 'PortalController@downloadPdf')->name('pekerja.pdf');
        Route::post('/pilih/{id}', 'PortalSelectionController@toggle')->name('pilih.toggle');
        Route::post('/request-interview', 'PortalSelectionController@requestInterview')->name('request-interview');
        Route::post('/hubungi-admin', 'PortalSelectionController@contactAdmin')->name('hubungi-admin');
    });
});

Route::prefix('admin')->namespace('Admin')->name('admin.')->group(function () {

    Route::namespace('Auth')->group(function () {
        Route::middleware('guest:admin')->group(function () {
            Route::get('/', 'LoginController@showLoginForm')->name('login');
            Route::post('/', 'LoginController@login')->middleware('throttle:5,1');
        });

        Route::middleware('auth:admin')->group(function () {
            Route::post('/logout', 'LoginController@logout')->name('logout');
        });
    });

    Route::middleware(['auth:admin', 'admin.role:owner,admin_brunei,admin_indonesia'])->group(function () {

        Route::prefix('/password')->group(function () {
            Route::get('/', 'UserController@password')->name('password');
            Route::post('/', 'UserController@passwordUpdate');
        });

        Route::prefix('/profile')->group(function () {
            Route::get('/', 'UserController@profile')->name('profile');
            Route::post('/', 'UserController@updateProfil');
        });

        // Manajemen Biodata Pekerja & Direct PDF (Owner, Admin Brunei, Admin Indonesia - dengan pembatasan data milik sendiri untuk Admin Indonesia)
        Route::prefix('/pekerja')->name('pekerja.')->group(function () {
            Route::get('/', 'PekerjaController@index')->name('index');
            Route::get('/data', 'PekerjaController@data')->name('data');
            Route::get('/create', 'PekerjaController@create')->name('create');
            Route::post('/store', 'PekerjaController@store')->name('store');
            Route::get('/{id}', 'PekerjaController@show')->whereNumber('id')->name('show');
            Route::get('/{id}/edit', 'PekerjaController@edit')->whereNumber('id')->name('edit');
            Route::post('/{id}/update', 'PekerjaController@update')->whereNumber('id')->name('update');
            Route::post('/{id}/status', 'PekerjaController@updateStatus')->whereNumber('id')->name('status');
            Route::get('/{id}/pdf', 'PekerjaController@pdf')->whereNumber('id')->name('pdf');
            Route::get('/{id}/dokumen/{type}', 'PekerjaController@dokumen')->whereNumber('id')->name('dokumen');
            Route::get('/{id}/documents/{docId}', 'PekerjaDocumentController@show')->whereNumber(['id', 'docId'])->name('documents.show');
            Route::middleware('admin.role:owner,admin_brunei')->group(function () {
                Route::post('/{id}/documents', 'PekerjaDocumentController@store')->whereNumber('id')->name('documents.store');
                Route::delete('/{id}/documents/{docId}', 'PekerjaDocumentController@destroy')->whereNumber(['id', 'docId'])->name('documents.destroy');
            });
            Route::delete('/{id}/delete', 'PekerjaController@destroy')->whereNumber('id')->name('delete');
        });

        // Master Work Preferences (Pilih untuk semua admin; Tambah / Ubah / Hapus khusus Owner & Admin Brunei)
        Route::prefix('/work-preferences')->name('work-preferences.')->group(function () {
            Route::get('/', 'WorkPreferenceController@index')->name('index');
            Route::middleware('admin.role:owner,admin_brunei')->group(function () {
                Route::post('/', 'WorkPreferenceController@store')->name('store');
                Route::put('/{id}', 'WorkPreferenceController@update')->name('update');
                Route::delete('/{id}', 'WorkPreferenceController@destroy')->name('delete');
            });
        });

        // Routes khusus Owner & Admin Brunei (Admin Indonesia ditolak 403)
        Route::middleware('admin.role:owner,admin_brunei')->group(function () {
            Route::get('/beranda', 'DashboardController@index')->name('dashboard');

            // Manajemen Job / Lowongan
            Route::prefix('/lowongan')->name('lowongan.')->group(function () {
                Route::get('/', 'LowonganController@index')->name('index');
                Route::get('/create', 'LowonganController@create')->name('create');
                Route::post('/store', 'LowonganController@store')->name('store');
                Route::get('/data', 'LowonganController@data')->name('data');
                Route::get('/{id}', 'LowonganController@show')->whereNumber('id')->name('show');
                Route::get('/{id}/edit', 'LowonganController@edit')->whereNumber('id')->name('edit');
                Route::post('/{id}/update', 'LowonganController@update')->whereNumber('id')->name('update');
                Route::post('/{id}/status', 'LowonganController@updateStatus')->whereNumber('id')->name('status');
                Route::delete('/{id}/delete', 'LowonganController@destroy')->whereNumber('id')->name('delete');
            });

            // Manajemen Pesanan Majikan (Log WA)
            Route::prefix('/pemesanan')->name('pemesanan.')->group(function () {
                Route::get('/', 'PemesananController@index')->name('index');
                Route::get('/data', 'PemesananController@data')->name('data');
                Route::post('/{id}/status', 'PemesananController@updateStatus')->name('status');
                Route::delete('/{id}/delete', 'PemesananController@destroy')->name('delete');
            });

            // Laporan Pendataan Pekerja Masuk & Diterima (Harian, Bulanan, Tahunan - Excel & PDF)
            Route::prefix('/laporan')->name('laporan.')->group(function () {
                Route::get('/', 'LaporanController@index')->name('index');
                Route::get('/data', 'LaporanController@data')->name('data');
                Route::get('/export-excel', 'LaporanController@exportExcel')->name('export-excel');
                Route::get('/export-pdf', 'LaporanController@exportPdf')->name('export-pdf');
            });

            // Manajemen Enquiry Client & Akun Client (Owner & Admin Brunei)
            Route::prefix('/enquiries')->name('enquiries.')->group(function () {
                Route::get('/', 'EnquiryController@index')->name('index');
                Route::post('/{id}/confirm', 'EnquiryController@confirm')->name('confirm');
                Route::post('/{id}/cancel', 'EnquiryController@cancel')->name('cancel');
                Route::delete('/{id}/delete', 'EnquiryController@destroy')->name('delete');
            });

            Route::prefix('/client-accounts')->name('client-accounts.')->group(function () {
                Route::get('/', 'ClientAccountController@index')->name('index');
                Route::post('/{id}/toggle', 'ClientAccountController@toggleStatus')->name('toggle');
                Route::post('/{id}/reset-password', 'ClientAccountController@resetPassword')->name('reset-password');
                Route::delete('/{id}/delete', 'ClientAccountController@destroy')->name('delete');
            });

            Route::prefix('/selections')->name('selections.')->group(function () {
                Route::get('/', 'SelectionController@index')->name('index');
                Route::post('/{id}/schedule', 'SelectionController@schedule')->name('schedule');
                Route::post('/{id}/approve', 'SelectionController@approve')->name('approve');
                Route::post('/{id}/cancel', 'SelectionController@cancel')->name('cancel');
            });
        });

        // Manajemen Staff, Pengaturan WA & Link Biodata Negara (Khusus Owner)
        Route::middleware('admin.role:owner')->group(function () {
            Route::prefix('/staff')->name('staff.')->group(function () {
                Route::get('/', 'StaffController@index')->name('index');
                Route::get('/create', 'StaffController@create')->name('create');
                Route::post('/store', 'StaffController@store')->name('store');
                Route::get('/data', 'StaffController@data')->name('data');
                Route::get('/{id}', 'StaffController@show')->whereNumber('id')->name('show');
                Route::get('/{id}/edit', 'StaffController@edit')->whereNumber('id')->name('edit');
                Route::post('/{id}/update', 'StaffController@update')->whereNumber('id')->name('update');
                Route::delete('/{id}/hapus', 'StaffController@destroy')->whereNumber('id')->name('delete');
            });

            Route::get('/pengaturan-wa', 'WaSettingController@edit')->name('wa-setting.edit');
            Route::put('/pengaturan-wa', 'WaSettingController@update')->name('wa-setting.update');

            Route::prefix('/biodata-links')->name('biodata-links.')->group(function () {
                Route::get('/', 'BiodataLinkController@index')->name('index');
                Route::post('/country', 'BiodataLinkController@storeCountry')->name('country');
                Route::post('/store', 'BiodataLinkController@store')->name('store');
                Route::post('/{id}/toggle', 'BiodataLinkController@toggle')->whereNumber('id')->name('toggle');
                Route::post('/{id}/regenerate', 'BiodataLinkController@regenerate')->whereNumber('id')->name('regenerate');
                Route::delete('/{id}/delete', 'BiodataLinkController@destroy')->whereNumber('id')->name('delete');
            });
        });
    });
});
