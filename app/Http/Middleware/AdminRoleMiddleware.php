<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminRoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $admin = auth()->guard('admin')->user();
        if (!$admin || ($admin->is_active === false)) {
            auth()->guard('admin')->logout();
            return redirect()->route('admin.login');
        }

        if (!empty($roles) && !in_array($admin->level, $roles, true)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
