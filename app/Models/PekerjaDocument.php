<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PekerjaDocument extends Model
{
    use HasFactory;

    protected $table = 'pekerja_documents';

    protected $fillable = [
        'pekerja_id',
        'category',
        'title',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'notes',
        'uploaded_by',
    ];

    protected $appends = [
        'url',
        'download_url',
        'is_image',
        'is_pdf',
        'formatted_size',
    ];

    public function pekerja()
    {
        return $this->belongsTo(Pekerja::class, 'pekerja_id');
    }

    public function uploader()
    {
        return $this->belongsTo(Admin::class, 'uploaded_by');
    }

    public function getUrlAttribute(): string
    {
        return route('admin.pekerja.documents.show', [
            'id' => $this->pekerja_id,
            'docId' => $this->id,
        ]);
    }

    public function getDownloadUrlAttribute(): string
    {
        return route('admin.pekerja.documents.show', [
            'id' => $this->pekerja_id,
            'docId' => $this->id,
            'download' => 1,
        ]);
    }

    public function getIsImageAttribute(): bool
    {
        $mime = strtolower((string) $this->mime_type);
        if (str_starts_with($mime, 'image/')) {
            return true;
        }
        $ext = strtolower(pathinfo((string) $this->file_path, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
    }

    public function getIsPdfAttribute(): bool
    {
        $mime = strtolower((string) $this->mime_type);
        if ($mime === 'application/pdf') {
            return true;
        }
        return strtolower(pathinfo((string) $this->file_path, PATHINFO_EXTENSION)) === 'pdf';
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) ($this->file_size ?? 0);
        if ($bytes <= 0) {
            return '-';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        return number_format($bytes / 1024, 1) . ' KB';
    }
}
