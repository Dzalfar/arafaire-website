<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use App\Models\WaSetting;
use App\Models\ActivityLog;

class WaSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:admin', 'admin.role:owner']);
    }

    public function edit()
    {
        return Inertia::render('WaSetting/Index', [
            'setting' => WaSetting::current(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'brunei_admin_number' => 'required|string|max:40',
            'account_valid_days' => 'required|integer|min:1|max:30',
            'enquiry_template' => 'required|string|max:1000',
            'account_template' => 'required|string|max:1000',
            'selection_template' => 'required|string|max:1000',
        ]);

        $setting = WaSetting::current();
        $setting->update($data);

        ActivityLog::record('wa_setting.updated', WaSetting::class, $setting->id, [
            'brunei_admin_number' => $setting->brunei_admin_number,
            'account_valid_days' => $setting->account_valid_days,
        ]);

        return redirect()->route('admin.wa-setting.edit')->with('success', 'WhatsApp settings updated successfully!');
    }
}
