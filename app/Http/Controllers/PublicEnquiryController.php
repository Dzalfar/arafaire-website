<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\ClientEnquiry;
use App\Notifications\NewClientEnquiry;
use App\Services\WhatsappLinkService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PublicEnquiryController extends Controller
{
    public function create()
    {
        return Inertia::render('Public/Enquiry');
    }

    public function store(Request $request)
    {
        if ($request->filled('website')) {
            return response()->json([
                'success' => false,
                'message' => 'Permintaan tidak valid.',
            ], 422);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'need_type' => 'required|string|max:100',
            'note' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'need_type.required' => 'Jenis kebutuhan wajib dipilih.',
        ]);

        $normalizedPhone = WhatsappLinkService::normalizePhone($validated['phone']);
        $phoneValue = $normalizedPhone ?: trim($validated['phone']);

        $existing = ClientEnquiry::where('phone', $phoneValue)
            ->where('status', 'new')
            ->latest()
            ->first();

        if ($existing) {
            $existing->update([
                'name' => trim($validated['name']),
                'need_type' => $validated['need_type'],
                'note' => $validated['note'] ?? $existing->note,
            ]);

            return response()->json([
                'success' => true,
                'enquiry_id' => $existing->id,
                'duplicate' => true,
                'wa_url' => WhatsappLinkService::enquiryUrl($existing),
            ]);
        }

        $enquiry = ClientEnquiry::create([
            'name' => trim($validated['name']),
            'phone' => $phoneValue,
            'need_type' => $validated['need_type'],
            'note' => $validated['note'] ?? null,
            'status' => 'new',
        ]);

        $admins = Admin::whereIn('level', [Admin::ROLE_OWNER, Admin::ROLE_ADMIN_BRUNEI])
            ->where('is_active', true)
            ->get();

        foreach ($admins as $admin) {
            $admin->notify(new NewClientEnquiry($enquiry));
        }

        return response()->json([
            'success' => true,
            'enquiry_id' => $enquiry->id,
            'wa_url' => WhatsappLinkService::enquiryUrl($enquiry),
        ]);
    }
}
