<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ClientAccount;

class EnsureClientActive
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->guard('web')->user();
        if (!$user || $user->role !== 'client' || !$user->is_active) {
            auth()->guard('web')->logout();
            return redirect()->route('portal.login')->withErrors(['login' => 'Silakan login menggunakan akun Client yang aktif.']);
        }

        $account = ClientAccount::where('user_id', $user->id)->latest('id')->first();
        if (!$account || in_array($account->status, ['expired', 'disabled', 'deleted'], true)) {
            auth()->guard('web')->logout();
            return redirect()->route('portal.login')->withErrors(['login' => 'Masa berlaku akun Anda telah berakhir atau dinonaktifkan. Hubungi Admin Arafaire untuk perpanjangan.']);
        }

        if ($account->expires_at && $account->expires_at->isPast() && $account->status !== 'hired') {
            $account->update(['status' => 'expired']);
            $account->enquiry?->update(['status' => 'expired']);
            auth()->guard('web')->logout();
            return redirect()->route('portal.login')->withErrors(['login' => 'Masa berlaku akun 3 hari Anda telah berakhir.']);
        }

        return $next($request);
    }
}
