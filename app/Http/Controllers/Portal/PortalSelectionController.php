<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Admin;
use App\Models\ClientAccount;
use App\Models\Pekerja;
use App\Models\WorkerSelection;
use App\Notifications\WorkerSelected;
use App\Services\WhatsappLinkService;
use Illuminate\Http\Request;

class PortalSelectionController extends Controller
{
    public function toggle(Request $request, $pekerjaId)
    {
        $user = auth()->guard('web')->user();
        $account = ClientAccount::where('user_id', $user->id)
            ->latest('id')
            ->firstOrFail();

        $existing = WorkerSelection::where('client_account_id', $account->id)
            ->where('pekerja_id', $pekerjaId)
            ->first();

        if ($existing) {
            if ($existing->status === 'processed') {
                return redirect()->back(302, [], route('portal.index'))->with('error', 'This candidate is already hired/placed and cannot be removed.');
            }
            if ($existing->status === 'cancelled') {
                $availablePekerja = Pekerja::whereIn('status', ['tersedia', 'dipesan'])->find($pekerjaId);
                if (!$availablePekerja) {
                    return redirect()->back(302, [], route('portal.index'))->with('error', 'This candidate is no longer available for selection.');
                }
                $currentCount = WorkerSelection::where('client_account_id', $account->id)
                    ->where('status', '!=', 'cancelled')
                    ->count();
                if ($currentCount >= 4) {
                    return redirect()->back(302, [], route('portal.index'))->with('error', 'Maximum 4 candidates can be selected.');
                }
                $existing->update([
                    'status' => 'pending',
                    'preferred_date' => null,
                    'preferred_time' => null,
                    'interview_method' => null,
                    'client_notes' => null,
                    'scheduled_at' => null,
                    'interview_link' => null,
                    'admin_notes' => null,
                ]);
                return redirect()->back(302, [], route('portal.index'))->with('success', 'Candidate added to your selection list.');
            }
            $existing->delete();
            return redirect()->back(302, [], route('portal.index'))->with('success', 'Candidate removed from your selection list.');
        }

        $currentCount = WorkerSelection::where('client_account_id', $account->id)
            ->where('status', '!=', 'cancelled')
            ->count();
        if ($currentCount >= 4) {
            return redirect()->back(302, [], route('portal.index'))->with('error', 'Maximum 4 candidates can be selected.');
        }

        $pekerja = Pekerja::whereIn('status', ['tersedia', 'dipesan'])->findOrFail($pekerjaId);

        WorkerSelection::create([
            'client_account_id' => $account->id,
            'pekerja_id' => $pekerja->id,
            'status' => 'pending',
        ]);

        ActivityLog::create([
            'actor_type' => 'client',
            'actor_id' => $user->id,
            'action' => 'worker_selected',
            'subject_type' => Pekerja::class,
            'subject_id' => $pekerja->id,
            'meta' => ['client_account_id' => $account->id],
        ]);

        $admins = Admin::whereIn('level', [Admin::ROLE_OWNER, Admin::ROLE_ADMIN_BRUNEI])
            ->where('is_active', true)
            ->get();
        foreach ($admins as $admin) {
            $admin->notify(new WorkerSelected($account, $pekerja));
        }

        return redirect()->back(302, [], route('portal.index'))->with('success', 'Candidate added to your selection list.');
    }

    public function requestInterview(Request $request)
    {
        $user = auth()->guard('web')->user();
        $account = ClientAccount::with(['selections.pekerja'])
            ->where('user_id', $user->id)
            ->latest('id')
            ->firstOrFail();

        $validated = $request->validate([
            'pekerja_ids' => ['nullable', 'array'],
            'pekerja_ids.*' => ['integer'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'string', 'max:40'],
            'interview_method' => ['required', 'in:whatsapp_video,zoom,google_meet,office'],
            'client_notes' => ['nullable', 'string', 'max:500'],
        ], [
            'preferred_date.required' => 'Please choose your preferred interview date.',
            'preferred_date.after_or_equal' => 'Preferred interview date must be today or a future date.',
            'preferred_time.required' => 'Please choose your preferred interview time.',
            'interview_method.required' => 'Please select an interview method.',
        ]);

        $query = WorkerSelection::where('client_account_id', $account->id)
            ->whereIn('status', ['pending', 'interview_requested', 'interview_scheduled']);

        if (!empty($validated['pekerja_ids'])) {
            $query->whereIn('pekerja_id', $validated['pekerja_ids']);
        }

        $targets = $query->with('pekerja')->get();
        if ($targets->isEmpty()) {
            return redirect()->back(302, [], route('portal.index'))->withErrors([
                'preferred_date' => 'No active candidate to schedule. Please select an available candidate first (already Hired candidates cannot be scheduled).',
            ]);
        }

        foreach ($targets as $sel) {
            $sel->update([
                'status' => 'interview_requested',
                'preferred_date' => $validated['preferred_date'],
                'preferred_time' => $validated['preferred_time'],
                'interview_method' => $validated['interview_method'],
                'client_notes' => $validated['client_notes'] ?? null,
            ]);

            ActivityLog::create([
                'actor_type' => 'client',
                'actor_id' => $user->id,
                'action' => 'interview_requested',
                'subject_type' => WorkerSelection::class,
                'subject_id' => $sel->id,
                'meta' => [
                    'pekerja_id' => $sel->pekerja_id,
                    'preferred_date' => $validated['preferred_date'],
                    'preferred_time' => $validated['preferred_time'],
                    'interview_method' => $validated['interview_method'],
                ],
            ]);
        }

        $admins = Admin::whereIn('level', [Admin::ROLE_OWNER, Admin::ROLE_ADMIN_BRUNEI])
            ->where('is_active', true)
            ->get();
        $firstWorker = $targets->first()?->pekerja;
        if ($firstWorker) {
            foreach ($admins as $admin) {
                $admin->notify(new WorkerSelected($account, $firstWorker));
            }
        }

        return redirect()->back(302, [], route('portal.index'))->with('success', 'Interview request submitted! Our Admin will confirm your schedule shortly.');
    }

    public function contactAdmin()
    {
        $user = auth()->guard('web')->user();
        $account = ClientAccount::with(['selections' => function ($q) {
                $q->where('status', '!=', 'cancelled')->with('pekerja');
            }])
            ->where('user_id', $user->id)
            ->latest('id')
            ->firstOrFail();

        $labels = $account->selections
            ->map(function ($sel) {
                $p = $sel->pekerja;
                if (!$p) {
                    return null;
                }
                return $p->nama . ($p->kode_pekerja ? ' (' . $p->kode_pekerja . ')' : '');
            })
            ->filter()
            ->values()
            ->all();

        if (empty($labels)) {
            return response()->json([
                'success' => false,
                'message' => 'Pilih minimal 1 calon pekerja terlebih dahulu.',
            ], 422);
        }

        $waUrl = WhatsappLinkService::selectionUrl($user->username, $labels);

        return response()->json([
            'success' => true,
            'wa_url' => $waUrl,
        ]);
    }
}
