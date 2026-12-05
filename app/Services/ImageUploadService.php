<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class ImageUploadService
{
    /**
     * Optimize (resize + compress) and store an uploaded image to a Laravel Storage disk.
     * Automatically selects GD when Imagick is unavailable and falls back cleanly on error.
     */
    public static function storeOptimized(
        UploadedFile $file,
        string $disk,
        string $directory,
        int $maxDimension = 1000,
        int $quality = 82
    ): string {
        $directory = trim($directory, '/');

        try {
            $driver = extension_loaded('imagick') ? 'imagick' : 'gd';
            $manager = new ImageManager(['driver' => $driver]);
            $img = $manager->make($file->getRealPath());
            $img->orientate();
            $img->resize($maxDimension, $maxDimension, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $encoded = (string) $img->encode('jpg', $quality);
            $relativePath = $directory . '/' . Str::random(32) . '.jpg';
            Storage::disk($disk)->put($relativePath, $encoded);

            return $relativePath;
        } catch (\Throwable $e) {
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $relativePath = $directory . '/' . Str::random(32) . '.' . $ext;
            Storage::disk($disk)->put($relativePath, fopen($file->getRealPath(), 'r+'));

            return $relativePath;
        }
    }
}
