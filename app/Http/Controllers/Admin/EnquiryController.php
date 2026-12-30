<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ClientAccount;
use App\Models\ClientEnquiry;
use App\Models\User;
use App\Models\WaSetting;
use App\Notifications\NewClientEnquiry;
use App\Services\WhatsappLinkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $admin = auth()->guard('admin')->user();
        if ($admin) {
            $admin->unreadNotifications()
                ->where('type', NewClientEnquiry::class)
                ->update(['read_at' => now()]);
        }

        $query = ClientEnquiry::with(['clientAccount.user', 'handler'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('need_type', 'like', "%{$search}%");
            });
        }

        $enquiries = $query->paginate(15)->withQueryString();

        return Inertia::render('Enquiry/Index', [
            'enquiries' => $enquiries,
            'filters' => $request->only(['status', 'search']),
            'generatedCredentials' => session('generated_credentials'),
        ]);
    }

    public function confirm($id)
    {
        $enquiry = ClientEnquiry::with('clientAccount')->findOrFail($id);

        if ($enquiry->clientAccount) {
            return redirect()->route('admin.enquiries.index')->with('error', 'This enquiry already has a client account.');
        }

        $adminId = auth()->guard('admin')->id();
        $validDays = (int) (WaSetting::current()->account_valid_days ?: 3);

        $result = DB::transaction(function () use ($enquiry, $adminId, $validDays) {
            do {
                $username = 'client-' . str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
            } while (User::where('username', $username)->exists());

            $plainPassword = Str::random(10);

            $user = User::create([
                'username' => $username,
                'nama' => $enquiry->name,
                'email' => $username . '@client.arafaire.local',
                'password' => Hash::make($plainPassword),
                'role' => 'client',
                'is_active' => true,
                'aktif' => 1,
            ]);
            $user->email_verified_at = now();
            $user->save();

            $account = ClientAccount::create([
                'user_id' => $user->id,
                'enquiry_id' => $enquiry->id,
                'created_by' => $adminId,
                'status' => 'pending_login',
                'valid_days' => $validDays,
                'first_login_at' => null,
                'expires_at' => null,
            ]);

            $enquiry->update([
                'status' => 'account_created',
                'handled_by' => $adminId,
                'confirmed_at' => now(),
            ]);

            ActivityLog::create([
                'actor_type' => 'admin',
                'actor_id' => $adminId,
                'action' => 'client_account_created',
                'subject_type' => ClientAccount::class,
                'subject_id' => $account->id,
                'meta' => [
                    'enquiry_id' => $enquiry->id,
                    'username' => $username,
                    'valid_days' => $validDays,
                ],
            ]);

            $waUrl = WhatsappLinkService::accountUrl(
                $enquiry->phone,
                $enquiry->name,
                url('/portal/login'),
                $username,
                $plainPassword,
                $validDays
            );

            return [
                'client_name' => $enquiry->name,
                'client_phone' => $enquiry->phone,
                'username' => $username,
                'password' => $plainPassword,
                'valid_days' => $validDays,
                'portal_url' => url('/portal/login'),
                'wa_url' => $waUrl,
            ];
        });

        return redirect()->route('admin.enquiries.index')
            ->with('success', 'Client account created successfully.')
            ->with('generated_credentials', $result);
    }

    public function cancel($id)
    {
        $enquiry = ClientEnquiry::findOrFail($id);
        $enquiry->update([
            'status' => 'cancelled',
            'handled_by' => auth()->guard('admin')->id(),
        ]);

        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry marked as cancelled.');
    }

    public function destroy($id)
    {
        $enquiry = ClientEnquiry::findOrFail($id);
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted successfully.');
    }
}
