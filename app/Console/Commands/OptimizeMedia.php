<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Venue;
use App\Services\ImageCompressionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class OptimizeMedia extends Command
{
    protected $signature = 'media:optimize {--force : Terapkan perubahan (tanpa opsi ini hanya simulasi)}';

    protected $description = 'Kompres ulang foto venue & foto profil yang sudah tersimpan dan buat thumbnail venue yang belum ada';

    public function handle(ImageCompressionService $images): int
    {
        $apply = (bool) $this->option('force');
        $this->info($apply ? 'Mode TERAPKAN: file lama diganti hasil kompresi.' : 'Mode SIMULASI (tambahkan --force untuk menerapkan).');

        $saved = 0;
        $changed = 0;

        Venue::query()->where('image', 'like', 'venues/%')->each(function (Venue $venue) use ($images, $apply, &$saved, &$changed) {
            $path = $venue->image;
            $before = $this->size($path);
            if ($before === null) {
                return;
            }

            if (! $apply) {
                $this->line("venue #{$venue->id}: {$path} (".round($before / 1024).' KB)');

                return;
            }

            $new = $images->optimizeStored($path, 1600, 1200, withThumbnail: true);
            if ($new !== null) {
                $venue->forceFill(['image' => $new])->save();
                $images->delete($path);
                $saved += $before - ($this->size($new) ?? $before);
                $changed++;
            } else {
                $images->makeThumbnail($path);
            }
        });

        User::query()->whereNotNull('avatar')->where('avatar', 'not like', 'http%')->each(function (User $user) use ($images, $apply, &$saved, &$changed) {
            $path = $user->avatar;
            $before = $this->size($path);
            if ($before === null || ! $apply) {
                if ($before !== null) {
                    $this->line("avatar user #{$user->id}: {$path} (".round($before / 1024).' KB)');
                }

                return;
            }

            $new = $images->optimizeStored($path, 400, 400, square: true);
            if ($new !== null) {
                $user->forceFill(['avatar' => $new])->save();
                $images->delete($path);
                $saved += $before - ($this->size($new) ?? $before);
                $changed++;
            }
        });

        if ($apply) {
            $this->info("Selesai: {$changed} file dioptimasi, hemat ".round($saved / 1024).' KB.');
        }

        return self::SUCCESS;
    }

    private function size(string $path): ?int
    {
        $disk = Storage::disk('public');

        return $disk->exists($path) ? $disk->size($path) : null;
    }
}
