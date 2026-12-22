<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Pekerja extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pekerja';

    protected $fillable = [
        'lowongan_id',
        'country_id',
        'source',
        'created_by',
        'biodata_link_id',
        'kode_pekerja',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'umur',
        'jenis_kelamin',
        'status_perkawinan',
        'tinggi_badan',
        'berat_badan',
        'jumlah_anak',
        'umur_anak_laki',
        'umur_anak_perempuan',
        'umur_saudara_laki',
        'umur_saudara_perempuan',
        'anak_ke',
        'suku',
        'agama',
        'warganegara',
        'nama_pasangan',
        'umur_pasangan',
        'nama_ayah',
        'umur_ayah',
        'nama_ibu',
        'umur_ibu',
        'alamat',
        'phone',
        'kerja_terakhir',
        'pengalaman_kerja',
        'medical_check',
        'no_paspor',
        'tgl_keluar_paspor',
        'tempat_keluar_paspor',
        'tgl_expired_paspor',
        'pendidikan_terakhir',
        'bahasa_indonesia_tulis',
        'bahasa_indonesia_cakap',
        'bahasa_inggris_tulis',
        'bahasa_inggris_cakap',
        'bahasa_mandarin_tulis',
        'bahasa_mandarin_cakap',
        'warna_kulit',
        'work_preferences',
        'skills',
        'sim',
        'expected_salary',
        'total_deduction',
        'catatan_salary',
        'foto',
        'foto_passport',
        'foto_sim',
        'pdf_path',
        'status',
        'tanggal_masuk',
        'tanggal_diterima',
        'nama_majikan',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
        'tgl_keluar_paspor' => 'date:Y-m-d',
        'tgl_expired_paspor' => 'date:Y-m-d',
        'tanggal_masuk' => 'date:Y-m-d',
        'tanggal_diterima' => 'date:Y-m-d',
        'medical_check' => 'boolean',
        'work_preferences' => 'array',
        'sim' => 'array',
        'pengalaman_kerja' => 'array',
    ];

    protected $appends = [
        'status_label',
        'umur_hitung',
        'tanggal_lahir_formatted',
        'foto_sim_url',
        'foto_passport_url',
    ];

    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class, 'lowongan_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function biodataLink()
    {
        return $this->belongsTo(BiodataLink::class, 'biodata_link_id');
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'pekerja_id');
    }

    public function documents()
    {
        return $this->hasMany(PekerjaDocument::class, 'pekerja_id')->latest();
    }

    public function scopeTersedia($query)
    {
        return $query->whereIn('status', ['tersedia', 'dipesan']);
    }

    public function scopeDiterima($query)
    {
        return $query->where('status', 'diterima');
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'tersedia' => 'Available',
            'dipesan' => 'In Process / Reserved',
            'diterima' => 'Placed',
            'nonaktif' => 'Inactive',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getUmurHitungAttribute()
    {
        if (!empty($this->umur)) {
            return $this->umur;
        }
        if ($this->tanggal_lahir) {
            return Carbon::parse($this->tanggal_lahir)->age;
        }
        return '-';
    }

    public function getTanggalLahirFormattedAttribute()
    {
        if ($this->tanggal_lahir) {
            return Carbon::parse($this->tanggal_lahir)->format('d M Y');
        }
        return '-';
    }

    public function getFotoSimUrlAttribute()
    {
        if (empty($this->foto_sim)) {
            return null;
        }
        if (str_starts_with($this->foto_sim, 'private/')) {
            return route('admin.pekerja.dokumen', ['id' => $this->id, 'type' => 'sim']);
        }
        return $this->foto_sim;
    }

    public function getFotoPassportUrlAttribute()
    {
        if (empty($this->foto_passport)) {
            return null;
        }
        if (str_starts_with($this->foto_passport, 'private/')) {
            return route('admin.pekerja.dokumen', ['id' => $this->id, 'type' => 'passport']);
        }
        return $this->foto_passport;
    }
}

