<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Optimasi gambar upload: perbaiki orientasi EXIF, hapus metadata (re-encode), kecilkan dimensi,
 * simpan sebagai WebP (cadangan JPEG), dan buat thumbnail untuk daftar/kartu.
 */
class ImageCompressionService
{
    /** Batas piksel agar gambar "bom dekompresi" tidak menghabiskan memori server. */
    public const MAX_PIXELS = 40_000_000;

    public const THUMB_WIDTH = 480;

    public const THUMB_HEIGHT = 360;

    /**
     * Kompres gambar (rasio asli dipertahankan) dan simpan ke disk publik.
     *
     * @param  string  $directory  Direktori di disk publik (contoh: 'venues')
     * @param  bool  $withThumbnail  Buat juga thumbnail di '<direktori>/thumbs/'
     * @return string Path relatif file yang tersimpan (contoh: 'venues/abc.webp')
     */
    public function compressAndStore(
        UploadedFile $file,
        string $directory = 'venues',
        int $maxWidth = 1600,
        int $maxHeight = 1200,
        int $quality = 82,
        bool $withThumbnail = true
    ): string {
        return $this->process($file, $directory, $maxWidth, $maxHeight, $quality, false, $withThumbnail);
    }

    /** Potong persegi dari tengah (cover) lalu kompres — untuk foto profil. */
    public function compressSquareAndStore(UploadedFile $file, string $directory = 'avatars', int $size = 400, int $quality = 82): string
    {
        return $this->process($file, $directory, $size, $size, $quality, true, false);
    }

    /** Path thumbnail untuk sebuah gambar hasil kompresi ('venues/a.webp' → 'venues/thumbs/a.webp'). */
    public function thumbPath(string $path): string
    {
        $dir = trim(dirname($path), '.\\/');

        return ($dir !== '' ? $dir.'/' : '').'thumbs/'.pathinfo($path, PATHINFO_FILENAME).'.webp';
    }

    /** Hapus gambar beserta thumbnail-nya dari disk publik. */
    public function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http')) {
            return;
        }

        Storage::disk('public')->delete([$path, $this->thumbPath($path)]);
    }

    /** Bangun thumbnail untuk gambar yang sudah tersimpan di disk publik. */
    public function makeThumbnail(string $path): bool
    {
        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            return false;
        }

        $source = $this->load((string) $disk->get($path), $path);
        if (! $source) {
            return false;
        }

        $thumb = $this->resize($source, self::THUMB_WIDTH, self::THUMB_HEIGHT, false);
        $saved = $this->writeWebp($thumb, $this->thumbPath($path), 78);

        return $saved !== null;
    }

    /**
     * Kompres ulang gambar yang sudah tersimpan di disk publik. Mengembalikan path baru
     * (bisa berganti ekstensi) atau null bila tidak ada penghematan / gagal.
     */
    public function optimizeStored(string $path, int $maxWidth, int $maxHeight, bool $square = false, bool $withThumbnail = false, int $quality = 82): ?string
    {
        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            return null;
        }

        $originalSize = $disk->size($path);
        $source = $this->load((string) $disk->get($path), $path);
        if (! $source) {
            return null;
        }

        $image = $this->resize($source, $maxWidth, $maxHeight, $square);
        $directory = trim(dirname($path), '.\\/');
        $newPath = $this->writeWebp($image, ($directory !== '' ? $directory.'/' : '').Str::random(40).'.webp', $quality);
        if ($newPath === null) {
            return null;
        }

        if ($disk->size($newPath) >= $originalSize) {
            $disk->delete($newPath);

            return null;
        }

        if ($withThumbnail) {
            $this->makeThumbnail($newPath);
        }

        return $newPath;
    }

    private function process(UploadedFile $file, string $directory, int $maxWidth, int $maxHeight, int $quality, bool $square, bool $withThumbnail): string
    {
        $directory = trim($directory, '/');

        try {
            $contents = @file_get_contents($file->getRealPath());
            if ($contents === false) {
                return $file->store($directory, 'public');
            }

            $source = $this->load($contents, $file->getClientOriginalName());
            if (! $source) {
                return $file->store($directory, 'public');
            }

            $image = $this->resize($source, $maxWidth, $maxHeight, $square);
            $name = $directory.'/'.Str::random(40).'.webp';
            $path = $this->writeWebp($image, $name, $quality);

            if ($path === null) {
                return $file->store($directory, 'public');
            }

            // Hasil tidak boleh lebih besar dari file asli yang sudah cukup kecil.
            $disk = Storage::disk('public');
            if (! $square && $disk->size($path) >= $file->getSize() && $this->fitsWithin($contents, $maxWidth, $maxHeight)) {
                $disk->delete($path);
                $path = $file->store($directory, 'public');
            }

            if ($withThumbnail) {
                $this->makeThumbnail($path);
            }

            return $path;
        } catch (\Throwable) {
            return $file->store($directory, 'public');
        }
    }

    /** Muat gambar dari byte; null bila bukan gambar valid atau terlalu besar. Orientasi EXIF diperbaiki. */
    private function load(string $contents, string $nameHint = ''): ?GdImage
    {
        $info = @getimagesizefromstring($contents);
        if (! $info || ($info[0] * $info[1]) > self::MAX_PIXELS) {
            return null;
        }

        $image = @imagecreatefromstring($contents);
        if (! $image) {
            return null;
        }

        if (($info[2] ?? null) === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data('data://image/jpeg;base64,'.base64_encode($contents));
            $rotated = match ((int) ($exif['Orientation'] ?? 1)) {
                3 => imagerotate($image, 180, 0),
                6 => imagerotate($image, -90, 0),
                8 => imagerotate($image, 90, 0),
                default => $image,
            };
            if ($rotated instanceof GdImage) {
                $image = $rotated;
            }
        }

        return $image;
    }

    private function fitsWithin(string $contents, int $maxWidth, int $maxHeight): bool
    {
        $info = @getimagesizefromstring($contents);

        return $info && $info[0] <= $maxWidth && $info[1] <= $maxHeight;
    }

    /** Kecilkan gambar (tanpa memperbesar). $cover = potong persegi/seukuran kotak dari tengah. */
    private function resize(GdImage $source, int $maxWidth, int $maxHeight, bool $cover): GdImage
    {
        $w = imagesx($source);
        $h = imagesy($source);

        if ($cover) {
            $side = min($w, $h);
            $srcX = (int) (($w - $side) / 2);
            $srcY = (int) (($h - $side) / 2);
            $target = min($maxWidth, $maxHeight, $side);
            $out = imagecreatetruecolor($target, $target);
            imagealphablending($out, false);
            imagesavealpha($out, true);
            imagecopyresampled($out, $source, 0, 0, $srcX, $srcY, $target, $target, $side, $side);

            return $out;
        }

        $ratio = min($maxWidth / max(1, $w), $maxHeight / max(1, $h), 1.0);
        $tw = (int) max(1, round($w * $ratio));
        $th = (int) max(1, round($h * $ratio));

        $out = imagecreatetruecolor($tw, $th);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagefilledrectangle($out, 0, 0, $tw, $th, imagecolorallocatealpha($out, 255, 255, 255, 127));
        imagecopyresampled($out, $source, 0, 0, 0, 0, $tw, $th, $w, $h);

        return $out;
    }

    /** Tulis ke disk publik sebagai WebP (cadangan JPEG). Mengembalikan path relatif, atau null bila gagal. */
    private function writeWebp(GdImage $image, string $relativePath, int $quality): ?string
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory(trim(dirname($relativePath), '.\\/'));
        $full = $disk->path($relativePath);

        if (function_exists('imagewebp') && @imagewebp($image, $full, $quality)) {
            return $relativePath;
        }

        $jpg = preg_replace('/\.webp$/', '.jpg', $relativePath);
        $full = $disk->path($jpg);
        $flat = imagecreatetruecolor(imagesx($image), imagesy($image));
        imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
        imagecopy($flat, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));

        return @imagejpeg($flat, $full, $quality) ? $jpg : null;
    }
}
