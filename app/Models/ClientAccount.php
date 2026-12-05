<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'enquiry_id',
        'created_by',
        'status',
        'valid_days',
        'first_login_at',
        'expires_at',
        'last_login_at',
    ];

    protected $casts = [
        'first_login_at' => 'datetime',
        'expires_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function enquiry()
    {
        return $this->belongsTo(ClientEnquiry::class, 'enquiry_id');
    }

    public function selections()
    {
        return $this->hasMany(WorkerSelection::class, 'client_account_id');
    }

    public function activeSelections()
    {
        return $this->hasMany(WorkerSelection::class, 'client_account_id')->where('status', 'pending');
    }
}
