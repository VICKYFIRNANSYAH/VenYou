<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Venue;
use App\Services\ImageCompressionService;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaOptimizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** Gambar JPEG berisik (sulit dikompres) agar hasil kompresi nyata lebih kecil. */
    private function noisyJpeg(int $w, int $h, string $name = 'foto.jpg'): UploadedFile
    {
        $img = imagecreatetruecolor($w, $h);
        for ($i = 0; $i < 1500; $i++) {
            $x = random_int(0, $w);
            $y = random_int(0, $h);
            imagefilledrectangle($img, $x, $y, $x + random_int(4, 40), $y + random_int(4, 40), imagecolorallocate($img, random_int(0, 255), random_int(0, 255), random_int(0, 255)));
        }
        $tmp = tempnam(sys_get_temp_dir(), 'img');
        imagejpeg($img, $tmp, 95);

        return new UploadedFile($tmp, $name, 'image/jpeg', null, true);
    }

    private function dims(string $path): array
    {
        $info = getimagesize(Storage::disk('public')->path($path));

        return [$info[0], $info[1]];
    }

    public function test_large_image_is_resized_converted_to_webp_with_thumbnail(): void
    {
        $service = app(ImageCompressionService::class);
        $file = $this->noisyJpeg(3200, 2400);
        $originalSize = $file->getSize();

        $path = $service->compressAndStore($file, 'venues');

        $this->assertStringEndsWith('.webp', $path);
        [$w, $h] = $this->dims($path);
        $this->assertLessThanOrEqual(1600, $w);
        $this->assertLessThanOrEqual(1200, $h);
        $this->assertLessThan($originalSize, Storage::disk('public')->size($path));

        $thumb = $service->thumbPath($path);
        Storage::disk('public')->assertExists($thumb);
        [$tw] = $this->dims($thumb);
        $this->assertLessThanOrEqual(ImageCompressionService::THUMB_WIDTH, $tw);
    }

    public function test_square_avatar_is_cropped_to_400px(): void
    {
        $path = app(ImageCompressionService::class)->compressSquareAndStore($this->noisyJpeg(1200, 800), 'avatars');

        $this->assertSame([400, 400], $this->dims($path));
        Storage::disk('public')->assertMissing(app(ImageCompressionService::class)->thumbPath($path));
    }

    public function test_small_image_is_never_enlarged(): void
    {
        $path = app(ImageCompressionService::class)->compressAndStore($this->noisyJpeg(300, 200), 'venues');

        [$w, $h] = $this->dims($path);
        $this->assertSame([300, 200], [$w, $h]);
    }

    public function test_non_image_content_falls_back_to_plain_store(): void
    {
        $file = UploadedFile::fake()->createWithContent('rusak.jpg', 'bukan gambar');

        $path = app(ImageCompressionService::class)->compressAndStore($file, 'venues');

        Storage::disk('public')->assertExists($path);
    }

    public function test_delete_removes_image_and_thumbnail(): void
    {
        $service = app(ImageCompressionService::class);
        $path = $service->compressAndStore($this->noisyJpeg(2000, 1500), 'venues');
        $thumb = $service->thumbPath($path);
        Storage::disk('public')->assertExists([$path, $thumb]);

        $service->delete($path);

        Storage::disk('public')->assertMissing([$path, $thumb]);
    }

    public function test_user_avatar_upload_is_compressed_and_old_file_removed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name, 'email' => $user->email, 'avatar' => $this->noisyJpeg(1500, 1000),
        ])->assertSessionHasNoErrors();

        $first = $user->fresh()->avatar;
        $this->assertStringStartsWith('avatars/', $first);
        $this->assertStringEndsWith('.webp', $first);
        $this->assertSame([400, 400], $this->dims($first));

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name, 'email' => $user->email, 'avatar' => $this->noisyJpeg(900, 900),
        ]);

        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($user->fresh()->avatar);
    }

    public function test_admin_avatar_upload_is_compressed(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.settings.profile.update'), [
            'name' => $admin->name, 'email' => $admin->email, 'avatar' => $this->noisyJpeg(1600, 900),
        ])->assertSessionHasNoErrors();

        $this->assertSame([400, 400], $this->dims($admin->fresh()->avatar));
    }

    public function test_oversized_dimensions_are_rejected(): void
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('raksasa.png', 6500, 100);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name, 'email' => $user->email, 'avatar' => $file,
        ])->assertSessionHasErrors('avatar');
    }

    public function test_venue_upload_creates_thumbnail_and_thumb_url_uses_it(): void
    {
        $this->seed(VenueSeeder::class);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $venue = Venue::firstOrFail();

        $this->actingAs($admin)->post(route('admin.venues.update', $venue), [
            '_method' => 'PUT',
            'name' => $venue->name, 'sport' => $venue->sport, 'city' => $venue->city, 'area' => $venue->area,
            'address' => $venue->address, 'open_hour' => $venue->open_hour, 'close_hour' => $venue->close_hour,
            'description' => 'Deskripsi uji', 'is_active' => 1, 'image' => $this->noisyJpeg(2400, 1600),
        ])->assertSessionHasNoErrors();

        $venue->refresh();
        $this->assertStringStartsWith('venues/', $venue->image);
        $this->assertStringContainsString('/thumbs/', $venue->thumb_url);

        $this->actingAs($admin)->delete(route('admin.venues.destroy', $venue));
        Storage::disk('public')->assertMissing(app(ImageCompressionService::class)->thumbPath($venue->image));
    }

    public function test_thumb_url_falls_back_to_main_image_when_no_thumbnail(): void
    {
        $this->seed(VenueSeeder::class);
        $venue = Venue::firstOrFail();
        // Foto unggahan yang thumbnail-nya belum dibuat (bukan gambar bawaan yang punya varian kartu).
        $venue->image = 'venues/belum-ada-thumbnail.jpg';

        $this->assertSame($venue->image_url, $venue->thumb_url);
    }

    public function test_media_optimize_command_dry_run_then_force(): void
    {
        $this->seed(VenueSeeder::class);
        $venue = Venue::firstOrFail();
        $file = $this->noisyJpeg(3000, 2000);
        $old = $file->storeAs('venues', 'lama.jpg', 'public');
        $venue->forceFill(['image' => $old])->save();

        $this->artisan('media:optimize')->assertSuccessful();
        $this->assertSame($old, $venue->fresh()->image);
        Storage::disk('public')->assertExists($old);

        $this->artisan('media:optimize', ['--force' => true])->assertSuccessful();
        $new = $venue->fresh()->image;
        $this->assertNotSame($old, $new);
        $this->assertStringEndsWith('.webp', $new);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists([$new, app(ImageCompressionService::class)->thumbPath($new)]);
    }
}
