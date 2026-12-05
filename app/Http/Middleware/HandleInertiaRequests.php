<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Request as Req;
use Illuminate\Support\Facades\Auth;
use App\Helpers\MenuHelper;
use App\Models\Admin;
use App\Models\WaSetting;
use App\Models\ClientEnquiry;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $adminContact = null;
        try {
            $waSetting = WaSetting::first();
            if ($waSetting && !empty($waSetting->brunei_admin_number)) {
                $adminContact = $waSetting->brunei_admin_number;
            } else {
                $firstAdmin = Admin::where('level', 'admin_brunei')
                    ->whereNotNull('no_wa')
                    ->where('no_wa', '!=', '')
                    ->first()
                    ?? Admin::whereNotNull('no_wa')->where('no_wa', '!=', '')->first();
                $adminContact = $firstAdmin ? $firstAdmin->no_wa : '6738927926';
            }
        } catch (\Exception $e) {
            $adminContact = '6738927926';
        }

        $data = [
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'admin_wa' => $adminContact,
        ];

        if (Req::segment(1) == 'admin') {
            if (Auth::guard('admin')->check()) {
                $adminUser = $request->user('admin');
                $data['menu'] = MenuHelper::get();
                $data['user'] = $adminUser->only('id', 'nama', 'email', 'username', 'no_wa', 'level', 'level_label');
                if ($adminUser->isOwner() || $adminUser->isAdminBrunei()) {
                    try {
                        $data['new_enquiries_count'] = ClientEnquiry::where('status', 'new')->count();
                    } catch (\Exception $e) {
                        $data['new_enquiries_count'] = 0;
                    }
                }
            }
        }

        return array_merge(parent::share($request), $data);
    }

    protected function sharedValidationErrors()
    {
        if ($errors = session('errors')) {
            return $errors->getBag('default');
        }
        return (object)[];
    }
}
