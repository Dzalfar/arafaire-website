<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';

    protected $fillable = [
        'pekerja_id',
        'lowongan_id',
        'nama_majikan',
        'no_wa_majikan',
        'alamat_majikan',
        'catatan',
        'status',
    ];

    protected $appends = [
        'status_label',
    ];

    public function pekerja()
    {
        return $this->belongsTo(Pekerja::class, 'pekerja_id');
    }

    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class, 'lowongan_id');
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Baru Masuk (WA)',
            'dihubungi' => 'Sedang Diproses',
            'diterima' => 'Deal / Pekerja Diterima',
            'batal' => 'Batal',
        ];

        return $labels[$this->status] ?? $this->status;
    }
}

