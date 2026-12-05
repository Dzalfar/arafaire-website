<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\ClientAccount;
use Illuminate\Console\Command;

class ExpireClientAccounts extends Command
{
    protected $signature = 'clients:expire';

    protected $description = 'Nonaktifkan akun client yang melewati masa aktif (3 hari sejak login pertama atau 3 hari tidak pernah login sejak dibuat)';

    public function handle()
    {
        $expiredAccounts = ClientAccount::with(['user', 'enquiry'])
            ->whereIn('status', ['active', 'pending_login'])
            ->where(function ($q) {
                // (a) Sudah pernah login: expires_at sudah lewat
                $q->where(function ($q1) {
                    $q1->whereNotNull('expires_at')
                        ->where('expires_at', '<=', now());
                })
                // (b) Tidak pernah login: created_at + valid_days hari sudah lewat
                ->orWhere(function ($q2) {
                    $q2->whereNull('first_login_at')
                        ->whereRaw('DATE_ADD(created_at, INTERVAL COALESCE(valid_days, 3) DAY) <= NOW()');
                });
            })
            ->get();

        $count = 0;
        foreach ($expiredAccounts as $account) {
            $account->update(['status' => 'expired']);

            if ($account->user) {
                $account->user->update([
                    'is_active' => false,
                    'aktif' => 0,
                ]);
            }

            if ($account->enquiry && $account->enquiry->status !== 'hired') {
                $account->enquiry->update(['status' => 'expired']);
            }

            ActivityLog::create([
                'actor_type' => 'system',
                'actor_id' => null,
                'action' => 'client_account_expired',
                'subject_type' => ClientAccount::class,
                'subject_id' => $account->id,
                'meta' => [
                    'never_logged_in' => $account->first_login_at === null,
                ],
            ]);

            $count++;
        }

        $this->info("Expired {$count} client account(s).");

        return Command::SUCCESS;
    }
}
