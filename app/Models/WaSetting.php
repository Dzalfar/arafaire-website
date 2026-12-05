<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'brunei_admin_number',
        'enquiry_template',
        'account_template',
        'selection_template',
        'account_valid_days',
    ];

    public static function current(): self
    {
        return static::first() ?? static::create([
            'brunei_admin_number' => '6738927926',
            'enquiry_template' => "Hello Arafaire, I am {nama} ({no_wa}). I am looking for {kebutuhan}. {keterangan}",
            'account_template' => "Hello {nama}, thank you for contacting Arafaire Employment Agency.\nPlease view our candidate catalog:\nLink    : {url_portal}\nUsername: {username}\nPassword: {password}\nThis account is valid for {valid_days} days from your first login.",
            'selection_template' => "Hello Arafaire Admin, I am {username}. I have selected these candidates: {daftar_pekerja}. Please proceed.",
            'account_valid_days' => 3,
        ]);
    }
}
