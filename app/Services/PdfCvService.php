<?php

namespace App\Services;

use App\Models\Pekerja;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfCvService
{
    public static function generate(Pekerja $pekerja)
    {
        $fotoBase64 = null;
        if (!empty($pekerja->foto)) {
            $relative = ltrim(str_replace(url('/'), '', $pekerja->foto), '/');
            $fullPath = public_path($relative);
            if (is_file($fullPath)) {
                $imgData = @file_get_contents($fullPath);
                if ($imgData !== false) {
                    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION) ?: 'jpeg');
                    if ($ext === 'jpg') {
                        $ext = 'jpeg';
                    }
                    $fotoBase64 = 'data:image/' . $ext . ';base64,' . base64_encode($imgData);
                }
            }
        }

        return Pdf::loadView('pdf.biodata-pekerja', [
            'data' => $pekerja,
            'fotoBase64' => $fotoBase64,
        ])->setPaper('A4', 'portrait');
    }
}
