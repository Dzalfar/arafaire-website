<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkerSelection extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_account_id',
        'pekerja_id',
        'status',
        'preferred_date',
        'preferred_time',
        'interview_method',
        'client_notes',
        'scheduled_at',
        'interview_link',
        'admin_notes',
    ];

    protected $casts = [
        'preferred_date' => 'date:Y-m-d',
        'scheduled_at' => 'datetime',
    ];

    public function clientAccount()
    {
        return $this->belongsTo(ClientAccount::class, 'client_account_id');
    }

    public function pekerja()
    {
        return $this->belongsTo(Pekerja::class, 'pekerja_id');
    }
}
