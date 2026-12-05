<?php

namespace App\Helpers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use DB;

class MenuHelper
{
    public static function get()
    {
        $menuData = collect([]);
        $admin = auth()->guard('admin')->user();

        if ($admin && $admin->isAdminIndonesia()) {
            $menuData->push([
                "icon" => "fa fa-plus-circle",
                "name" => "Create Biodata",
                "to" => "admin.pekerja.create",
            ]);
            $menuData->push([
                "icon" => "fa fa-id-card",
                "name" => "My Biodata",
                "to" => "admin.pekerja.index",
            ]);
            return $menuData->all();
        }

        $menuData->push([
            "icon" => "fa fa-home",
            "name" => "Dashboard",
            "to" => "admin.dashboard",
        ]);

        $menuData->push([
            "icon" => "fa fa-id-card",
            "name" => "Worker Biodata",
            "to" => "admin.pekerja.index",
        ]);

        $menuData->push([
            "icon" => "fa fa-suitcase",
            "name" => "Jobs / Vacancies",
            "to" => "admin.lowongan.index",
        ]);

        $menuData->push([
            "icon" => "fab fa-whatsapp",
            "name" => "Employer Orders",
            "to" => "admin.pemesanan.index",
        ]);

        $newEnquiriesCount = \App\Models\ClientEnquiry::where('status', 'new')->count();
        $pendingSelectionsCount = \App\Models\WorkerSelection::where('status', 'pending')->count();

        $menuData->push([
            "icon" => "fa fa-inbox",
            "name" => "Client Enquiries",
            "to" => "admin.enquiries.index",
            "badge" => $newEnquiriesCount > 0 ? $newEnquiriesCount : null,
            "badge-variant" => "warning",
        ]);

        $menuData->push([
            "icon" => "fa fa-user-check",
            "name" => "Client Accounts",
            "to" => "admin.client-accounts.index",
        ]);

        $menuData->push([
            "icon" => "fa fa-hand-pointer",
            "name" => "Worker Selections",
            "to" => "admin.selections.index",
            "badge" => $pendingSelectionsCount > 0 ? $pendingSelectionsCount : null,
            "badge-variant" => "success",
        ]);

        $menuData->push([
            "icon" => "fa fa-chart-bar",
            "name" => "Reports (In & Placed)",
            "to" => "admin.laporan.index",
        ]);

        if ($admin && $admin->canManageStaff()) {
            $menuData->push([
                "icon" => "fa fa-users-cog",
                "name" => "Staff",
                "to" => "admin.staff.index",
            ]);
            $menuData->push([
                "icon" => "fab fa-whatsapp",
                "name" => "WA Settings",
                "to" => "admin.wa-setting.edit",
            ]);
            $menuData->push([
                "icon" => "fa fa-globe",
                "name" => "Country Biodata Links",
                "to" => "admin.biodata-links.index",
            ]);
        }

        return $menuData->all();
    }

    public static function user()
    {
        return [];
    }
}
