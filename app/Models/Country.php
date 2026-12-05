<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'iso_code',
        'flag_path',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function biodataLinks()
    {
        return $this->hasMany(BiodataLink::class, 'country_id');
    }

    public function pekerja()
    {
        return $this->hasMany(Pekerja::class, 'country_id');
    }
}
