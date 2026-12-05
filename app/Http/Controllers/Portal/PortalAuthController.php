<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ClientAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PortalAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('web')->check() && Auth::guard('web')->user()->role === 'client') {
            return redirect()->route('portal.index');
        }

        return Inertia::render('Portal/Login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::guard('web')->attempt([
            'username' => trim($credentials['username']),
            'password' => $credentials['password'],
        ])) {
            return back()->withErrors([
                'login' => 'Username atau password tidak sesuai.',
            ])->onlyInput('username');
        }

        $user = Auth::guard('web')->user();

        if ($user->role !== 'client' || !$user->is_active) {
            Auth::guard('web')->logout();
            return back()->withErrors([
                'login' => 'Akun Anda tidak aktif atau bukan akun Client.',
            ]);
        }

        $account = ClientAccount::where('user_id', $user->id)->latest('id')->first();

        if (!$account || in_array($account->status, ['expired', 'disabled', 'deleted'], true)) {
            Auth::guard('web')->logout();
            return back()->withErrors([
                'login' => 'Akun client Anda telah kedaluwarsa atau dinonaktifkan. Hubungi Admin Arafaire.',
            ]);
        }

        if ($account->first_login_at === null) {
            $validDays = (int) ($account->valid_days ?: 3);
            $account->update([
                'first_login_at' => now(),
                'expires_at' => now()->addDays($validDays),
                'last_login_at' => now(),
                'status' => 'active',
            ]);
        } elseif ($account->expires_at && $account->expires_at->isPast() && $account->status !== 'hired') {
            $account->update(['status' => 'expired']);
            $user->update(['is_active' => false, 'aktif' => 0]);
            $account->enquiry?->update(['status' => 'expired']);
            Auth::guard('web')->logout();

            return back()->withErrors([
                'login' => 'Masa berlaku akun Anda telah berakhir. Hubungi Admin Arafaire untuk perpanjangan.',
            ]);
        } else {
            $account->update(['last_login_at' => now()]);
        }

        $user->update(['last_login_at' => now()]);
        $request->session()->regenerate();

        ActivityLog::create([
            'actor_type' => 'client',
            'actor_id' => $user->id,
            'action' => 'client_login',
            'subject_type' => ClientAccount::class,
            'subject_id' => $account->id,
            'meta' => ['ip' => $request->ip()],
        ]);

        return redirect()->route('portal.index');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.login');
    }
}
