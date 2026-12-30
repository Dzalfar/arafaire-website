<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\WorkerSelection;
use App\Notifications\WorkerSelected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SelectionController extends Controller
{
    public function index(Request $request)
    {
        $admin = auth()->guard('admin')->user();
        if ($admin) {
            $admin->unreadNotifications()
                ->where('type', WorkerSelected::class)
                ->update(['read_at' => now()]);
        }

        $query = WorkerSelection::with([
            'clientAccount.user',
            'clientAccount.enquiry',
            'pekerja.lowongan',
            'pekerja.country',
        ])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('clientAccount.user', function ($uq) use ($search) {
                    $uq->where('username', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                })->orWhereHas('pekerja', function ($pq) use ($search) {
                    $pq->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode_pekerja', 'like', "%{$search}%");
                });
            });
        }

        return Inertia::render('Selection/Index', [
            'selections' => $query->paginate(15)->withQueryString(),
            'filters' => $request->only(['status', 'search']),
        ]);
    }

    public function schedule(Request $request, $id)
    {
        $selection = WorkerSelection::with(['clientAccount.user', 'pekerja'])->findOrFail($id);

        if (in_array($selection->status, ['processed', 'cancelled'], true)) {
            return redirect()->route('admin.selections.index')->with('error', 'Cannot schedule an interview for a processed or cancelled selection.');
        }

        $validated = $request->validate([
            'scheduled_date' => ['required', 'date'],
            'scheduled_time' => ['required', 'string', 'max:20'],
            'interview_method' => ['required', 'in:whatsapp_video,zoom,google_meet,office'],
            'interview_link' => ['nullable', 'string', 'max:500'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $scheduledAt = \Carbon\Carbon::parse($validated['scheduled_date'] . ' ' . $validated['scheduled_time']);
        } catch (\Throwable $e) {
            return redirect()->route('admin.selections.index')
                ->withErrors(['scheduled_time' => 'Invalid time format. Please use HH:MM (e.g. 10:00).'])
                ->with('error', 'Invalid interview time format. Please use HH:MM (e.g. 10:00).');
        }

        $selection->update([
            'status' => 'interview_scheduled',
            'scheduled_at' => $scheduledAt,
            'interview_method' => $validated['interview_method'],
            'interview_link' => $validated['interview_link'] ?? null,
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        ActivityLog::create([
            'actor_type' => 'admin',
            'actor_id' => auth()->guard('admin')->id(),
            'action' => 'interview_scheduled',
            'subject_type' => WorkerSelection::class,
            'subject_id' => $selection->id,
            'meta' => [
                'pekerja_id' => $selection->pekerja_id,
                'scheduled_at' => $scheduledAt->toDateTimeString(),
                'interview_method' => $validated['interview_method'],
            ],
        ]);

        return redirect()->route('admin.selections.index')->with('success', 'Interview schedule confirmed for ' . ($selection->pekerja?->nama ?? 'candidate') . '.');
    }

    public function approve($id)
    {
        $adminId = auth()->guard('admin')->id();
        $result = ['status' => 'ok', 'message' => ''];

        DB::transaction(function () use ($id, $adminId, &$result) {
            $selection = WorkerSelection::with(['clientAccount.user', 'clientAccount.enquiry'])
                ->where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($selection->status === 'processed') {
                $result = ['status' => 'info', 'message' => 'This worker selection is already processed.'];
                return;
            }

            if ($selection->status === 'cancelled') {
                $result = ['status' => 'error', 'message' => 'Cannot process a cancelled selection.'];
                return;
            }

            $pekerja = \App\Models\Pekerja::where('id', $selection->pekerja_id)
                ->lockForUpdate()
                ->first();

            if (!$pekerja) {
                $result = ['status' => 'error', 'message' => 'Candidate record no longer exists.'];
                return;
            }

            // Prevent double-hiring the same candidate by two different clients
            if ($pekerja->status === 'diterima') {
                $result = [
                    'status' => 'error',
                    'message' => 'Candidate "' . $pekerja->nama . '" is already placed/hired by another client (' . ($pekerja->nama_majikan ?: 'N/A') . ').',
                ];
                return;
            }

            $selection->update(['status' => 'processed']);

            $pekerja->update([
                'status' => 'diterima',
                'tanggal_diterima' => now()->toDateString(),
                'nama_majikan' => $selection->clientAccount?->user?->nama ?? $selection->clientAccount?->user?->username,
            ]);

            // Auto-cancel competing selections from other clients for the same candidate
            $competingCount = WorkerSelection::where('pekerja_id', $pekerja->id)
                ->where('id', '!=', $selection->id)
                ->whereIn('status', ['pending', 'interview_requested', 'interview_scheduled'])
                ->update([
                    'status' => 'cancelled',
                    'admin_notes' => 'Candidate has been placed with another client.',
                ]);

            if ($selection->clientAccount) {
                $selection->clientAccount->update(['status' => 'hired']);
                if ($selection->clientAccount->enquiry) {
                    $selection->clientAccount->enquiry->update(['status' => 'hired']);
                }
            }

            ActivityLog::create([
                'actor_type' => 'admin',
                'actor_id' => $adminId,
                'action' => 'worker_selection_approved',
                'subject_type' => WorkerSelection::class,
                'subject_id' => $selection->id,
                'meta' => [
                    'pekerja_id' => $selection->pekerja_id,
                    'client_account_id' => $selection->client_account_id,
                    'competing_cancelled' => $competingCount,
                ],
            ]);

            $result = [
                'status' => 'success',
                'message' => 'Worker selection processed! Candidate is now Placed and client account marked Hired.'
                    . ($competingCount > 0 ? " ({$competingCount} competing selection(s) auto-cancelled.)" : ''),
            ];
        });

        return redirect()->route('admin.selections.index')->with($result['status'], $result['message']);
    }

    public function cancel($id)
    {
        $selection = WorkerSelection::with(['clientAccount.enquiry', 'pekerja'])->findOrFail($id);

        if ($selection->status === 'cancelled') {
            return redirect()->route('admin.selections.index')->with('info', 'This selection is already cancelled.');
        }

        $wasProcessed = $selection->status === 'processed';
        $adminId = auth()->guard('admin')->id();

        DB::transaction(function () use ($selection, $wasProcessed, $adminId) {
            $selection->update([
                'status' => 'cancelled',
            ]);

            // Return worker back to 'tersedia' so they immediately reappear in Client Portal & biodata catalog
            if ($selection->pekerja && in_array($selection->pekerja->status, ['diterima', 'dipesan'], true)) {
                $selection->pekerja->update([
                    'status' => 'tersedia',
                    'tanggal_diterima' => null,
                    'nama_majikan' => null,
                ]);
            }

            // If client has no other processed/hired selections, revert client account & enquiry from 'hired'
            if ($wasProcessed && $selection->clientAccount) {
                $hasOtherHired = WorkerSelection::where('client_account_id', $selection->client_account_id)
                    ->where('id', '!=', $selection->id)
                    ->where('status', 'processed')
                    ->exists();

                if (!$hasOtherHired) {
                    if ($selection->clientAccount->status === 'hired') {
                        $selection->clientAccount->update(['status' => 'active']);
                    }
                    if ($selection->clientAccount->enquiry && $selection->clientAccount->enquiry->status === 'hired') {
                        $selection->clientAccount->enquiry->update(['status' => 'confirmed']);
                    }
                }
            }

            ActivityLog::create([
                'actor_type' => 'admin',
                'actor_id' => $adminId,
                'action' => 'worker_selection_cancelled',
                'subject_type' => WorkerSelection::class,
                'subject_id' => $selection->id,
                'meta' => [
                    'pekerja_id' => $selection->pekerja_id,
                    'was_processed' => $wasProcessed,
                ],
            ]);
        });

        $msg = $wasProcessed
            ? 'Placement cancelled! The candidate is now Available again and visible on the Client Portal.'
            : 'Selection cancelled. The candidate remains Available on the Client Portal.';

        return redirect()->route('admin.selections.index')->with('success', $msg);
    }
}
