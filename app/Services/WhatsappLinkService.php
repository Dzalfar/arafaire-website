<?php

namespace App\Services;

use App\Models\ClientEnquiry;
use App\Models\WaSetting;

class WhatsappLinkService
{
    public static function normalizePhone(?string $phone): string
    {
        $clean = preg_replace('/[^0-9]/', '', (string) $phone);
        if (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        }
        return $clean;
    }

    public static function buildUrl(string $phone, string $message): string
    {
        $clean = static::normalizePhone($phone);
        return 'https://wa.me/' . $clean . '?text=' . urlencode($message);
    }

    public static function bruneiAdminNumber(): string
    {
        $setting = WaSetting::current();
        return static::normalizePhone($setting->brunei_admin_number ?: '6738927926');
    }

    public static function enquiryUrl(ClientEnquiry $enquiry): string
    {
        $setting = WaSetting::current();
        $template = $setting->enquiry_template ?: 'Hello Arafaire, I am {nama} ({no_wa}). I am looking for {kebutuhan}. {keterangan}';

        $message = str_replace(
            ['{nama}', '{no_wa}', '{kebutuhan}', '{keterangan}'],
            [$enquiry->name, $enquiry->phone, $enquiry->need_type, $enquiry->note ?: '-'],
            $template
        );

        return static::buildUrl(static::bruneiAdminNumber(), $message);
    }

    public static function accountUrl(string $clientPhone, string $name, string $portalUrl, string $username, string $password, int $validDays): string
    {
        $setting = WaSetting::current();
        $template = $setting->account_template ?: "Hello {nama}, thank you for contacting Arafaire Employment Agency.\nPlease view our candidate catalog:\nLink    : {url_portal}\nUsername: {username}\nPassword: {password}\nThis account is valid for {valid_days} days from your first login.";

        $message = str_replace(
            ['{nama}', '{url_portal}', '{username}', '{password}', '{valid_days}'],
            [$name, $portalUrl, $username, $password, (string) $validDays],
            $template
        );

        return static::buildUrl($clientPhone, $message);
    }

    public static function selectionUrl(string $username, array $workerLabels): string
    {
        $setting = WaSetting::current();
        $template = $setting->selection_template ?: 'Hello Arafaire Admin, I am {username}. I have selected these candidates: {daftar_pekerja}. Please proceed.';

        $message = str_replace(
            ['{username}', '{daftar_pekerja}'],
            [$username, implode(', ', $workerLabels)],
            $template
        );

        return static::buildUrl(static::bruneiAdminNumber(), $message);
    }
}
