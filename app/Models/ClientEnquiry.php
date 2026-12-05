<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientEnquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'need_type',
        'note',
        'status',
        'handled_by',
        'confirmed_at',
    ];

    protected $casts = [
        'confirmed_at' => 'datetime',
    ];

    public function clientAccount()
    {
        return $this->hasOne(ClientAccount::class, 'enquiry_id');
    }

    public function handler()
    {
        return $this->belongsTo(Admin::class, 'handled_by');
    }
}
