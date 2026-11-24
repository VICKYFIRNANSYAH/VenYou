<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageCompressionService
{
    /**
     * Kompres dan optimasi file gambar upload ke disk publik.
     * Mengubah dimensi maksimal dan mengompres kualitas agar sangat ringan saat diakses pengguna.
     *
     * @param  string  $directory  Direktori di disk publik (contoh: 'venues')
     * @param  int  $maxWidth  Lebar maksimal dalam piksel (default: 1600)
     * @param  int  $maxHeight  Tinggi maksimal dalam piksel (default: 1200)
     * @param  int  $quality  Kualitas kompresi 1 - 100 (default: 82)
     * @return string Path relatif file yang tersimpan (contoh: 'venues/randomname.webp')
     */
    public function compressAndStore(
        UploadedFile $file,
        string $directory = 'venues',
        int $maxWidth = 1600,
        int $maxHeight = 1200,
        int $quality = 82
    ): string {
        try {
            $contents = @file_get_contents($file->getRealPath());
            if ($contents === false) {
                return $file->store($directory, 'public');
            }

            $sourceImage = @imagecreatefromstring($contents);
            if (! $sourceImage) {
                return $file->store($directory, 'public');
            }

            $origWidth = imagesx($sourceImage);
            $origHeight = imagesy($sourceImage);

            // Hitung rasio resize jika ukuran asli melebihi batas maksimal
            $ratio = min($maxWidth / max(1, $origWidth), $maxHeight / max(1, $origHeight), 1.0);
            $targetWidth = (int) max(1, round($origWidth * $ratio));
            $targetHeight = (int) max(1, round($origHeight * $ratio));

            $targetImage = imagecreatetruecolor($targetWidth, $targetHeight);

            // Pertahankan transparansi bila file PNG / WebP
            imagealphablending($targetImage, false);
            imagesavealpha($targetImage, true);
            $transparent = imagecolorallocatealpha($targetImage, 255, 255, 255, 127);
            imagefilledrectangle($targetImage, 0, 0, $targetWidth, $targetHeight, $transparent);

            imagecopyresampled(
                $targetImage,
                $sourceImage,
                0,
                0,
                0,
                0,
                $targetWidth,
                $targetHeight,
                $origWidth,
                $origHeight
            );

            $relativeDir = trim($directory, '/');
            Storage::disk('public')->makeDirectory($relativeDir);

            // Prioritaskan WebP untuk ukuran paling ringan dan performa terbaik di jaringan lambat
            $filename = Str::random(40).'.webp';
            $fullPath = Storage::disk('public')->path($relativeDir.'/'.$filename);

            $saved = false;
            if (function_exists('imagewebp')) {
                $saved = @imagewebp($targetImage, $fullPath, $quality);
            }

            // Fallback ke JPEG jika WebP tidak berhasil ditulis
            if (! $saved) {
                $filename = Str::random(40).'.jpg';
                $fullPath = Storage::disk('public')->path($relativeDir.'/'.$filename);
                $saved = @imagejpeg($targetImage, $fullPath, $quality);
            }

            imagedestroy($sourceImage);
            imagedestroy($targetImage);

            if ($saved) {
                return $relativeDir.'/'.$filename;
            }

            return $file->store($directory, 'public');
        } catch (\Throwable) {
            return $file->store($directory, 'public');
        }
    }
}
