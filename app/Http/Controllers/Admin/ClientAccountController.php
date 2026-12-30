<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ClientAccount;
use App\Services\WhatsappLinkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ClientAccountController extends Controller
{
    public function index(Request $request)
    {
        $query = ClientAccount::with(['user', 'enquiry', 'selections.pekerja.lowongan'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('username', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                })->orWhereHas('enquiry', function ($eq) use ($search) {
                    $eq->where('phone', 'like', "%{$search}%");
                });
            });
        }

        $accounts = $query->paginate(15)->withQueryString();

        return Inertia::render('ClientAccount/Index', [
            'accounts' => $accounts,
            'filters' => $request->only(['status', 'search']),
            'generatedCredentials' => session('generated_credentials'),
        ]);
    }

    public function toggleStatus($id)
    {
        $account = ClientAccount::with(['user', 'enquiry'])->findOrFail($id);

        if ($account->status === 'disabled') {
            $hasHired = $account->selections()->where('status', 'processed')->exists()
                || ($account->enquiry && $account->enquiry->status === 'hired');

            if ($hasHired) {
                $newStatus = 'hired';
            } else {
                $newStatus = $account->first_login_at ? 'active' : 'pending_login';
                if ($account->expires_at && $account->expires_at->isPast()) {
                    $newStatus = 'expired';
                }
            }
            $account->update(['status' => $newStatus]);
            if ($account->user) {
                $account->user->update(['is_active' => $newStatus !== 'expired', 'aktif' => $newStatus !== 'expired' ? 1 : 0]);
            }
            $msg = 'Client account reactivated.';
        } else {
            $account->update(['status' => 'disabled']);
            if ($account->user) {
                $account->user->update(['is_active' => false, 'aktif' => 0]);
            }
            $msg = 'Client account disabled.';
        }

        return redirect()->route('admin.client-accounts.index')->with('success', $msg);
    }

    public function resetPassword($id)
    {
        $account = ClientAccount::with(['user', 'enquiry'])->findOrFail($id);
        $user = $account->user;

        if (!$user) {
            return redirect()->route('admin.client-accounts.index')->with('error', 'Associated user not found.');
        }

        $plainPassword = Str::random(10);
        $user->update([
            'password' => Hash::make($plainPassword),
        ]);

        ActivityLog::create([
            'actor_type' => 'admin',
            'actor_id' => auth()->guard('admin')->id(),
            'action' => 'client_password_reset',
            'subject_type' => ClientAccount::class,
            'subject_id' => $account->id,
            'meta' => ['username' => $user->username],
        ]);

        $phone = $account->enquiry?->phone ?? '';
        $waUrl = $phone
            ? WhatsappLinkService::accountUrl(
                $phone,
                $user->nama,
                url('/portal/login'),
                $user->username,
                $plainPassword,
                (int) $account->valid_days
            )
            : null;

        return redirect()->route('admin.client-accounts.index')
            ->with('success', 'Client account password reset successfully.')
            ->with('generated_credentials', [
                'client_name' => $user->nama,
                'client_phone' => $phone,
                'username' => $user->username,
                'password' => $plainPassword,
                'valid_days' => (int) $account->valid_days,
                'portal_url' => url('/portal/login'),
                'wa_url' => $waUrl,
            ]);
    }

    public function destroy($id)
    {
        $account = ClientAccount::with('user')->findOrFail($id);

        DB::transaction(function () use ($account) {
            $user = $account->user;
            $account->delete();
            if ($user && $user->role === 'client') {
                $user->delete();
            }
        });

        return redirect()->route('admin.client-accounts.index')->with('success', 'Client account deleted successfully.');
    }
}
