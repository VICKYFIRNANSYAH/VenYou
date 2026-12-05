<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Venue;
use App\Models\VenuePhoto;
use App\Services\ImageCompressionService;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VenueGalleryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Venue $venue;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(VenueSeeder::class);
        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->venue = Venue::firstOrFail();
        $this->venue->photos()->delete();
    }

    private function jpeg(int $w = 1800, int $h = 1200, string $name = 'foto.jpg'): UploadedFile
    {
        $img = imagecreatetruecolor($w, $h);
        for ($i = 0; $i < 300; $i++) {
            $x = random_int(0, $w);
            $y = random_int(0, $h);
            imagefilledrectangle($img, $x, $y, $x + random_int(4, 60), $y + random_int(4, 60), imagecolorallocate($img, random_int(0, 255), random_int(0, 255), random_int(0, 255)));
        }
        $tmp = tempnam(sys_get_temp_dir(), 'img');
        imagejpeg($img, $tmp, 92);

        return new UploadedFile($tmp, $name, 'image/jpeg', null, true);
    }

    private function upload(array $files)
    {
        return $this->actingAs($this->admin)->post(route('admin.venues.photos.store', $this->venue), ['photos' => $files]);
    }

    public function test_multiple_photos_are_compressed_with_thumbnails_and_ordered(): void
    {
        $this->upload([$this->jpeg(2400, 1600, 'a.jpg'), $this->jpeg(1800, 1200, 'b.jpg'), $this->jpeg(1200, 800, 'c.jpg')])
            ->assertSessionHasNoErrors()->assertSessionHas('open_gallery', $this->venue->id);

        $photos = $this->venue->photos()->get();
        $this->assertCount(3, $photos);
        $this->assertSame([0, 1, 2], $photos->pluck('sort')->all());

        $service = app(ImageCompressionService::class);
        foreach ($photos as $photo) {
            $this->assertStringStartsWith('venues/gallery/', $photo->path);
            $this->assertStringEndsWith('.webp', $photo->path);
            Storage::disk('public')->assertExists($photo->path);
            Storage::disk('public')->assertExists($service->thumbPath($photo->path));
            $this->assertStringContainsString('/thumbs/', $photo->thumb_url);
            [$w, $h] = getimagesize(Storage::disk('public')->path($photo->path));
            $this->assertLessThanOrEqual(1600, $w);
            $this->assertLessThanOrEqual(1200, $h);
        }
    }

    public function test_upload_rejects_non_images_and_oversized_files(): void
    {
        $this->upload([UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')])->assertSessionHasErrors('photos.0');
        $this->upload([UploadedFile::fake()->create('besar.jpg', 6000, 'image/jpeg')])->assertSessionHasErrors('photos.0');
        $this->assertSame(0, $this->venue->photos()->count());
    }

    public function test_gallery_is_capped_per_venue(): void
    {
        for ($i = 0; $i < VenuePhoto::MAX_PER_VENUE - 1; $i++) {
            $this->venue->photos()->create(['path' => 'images/hero-arena.jpg', 'sort' => $i]);
        }

        $this->upload([$this->jpeg(800, 600, 'a.jpg'), $this->jpeg(800, 600, 'b.jpg')])->assertSessionHas('success');
        $this->assertSame(VenuePhoto::MAX_PER_VENUE, $this->venue->photos()->count());

        $this->upload([$this->jpeg(800, 600)])->assertSessionHas('error');
        $this->assertSame(VenuePhoto::MAX_PER_VENUE, $this->venue->photos()->count());
    }

    public function test_caption_can_be_updated_and_cleared(): void
    {
        $this->upload([$this->jpeg(800, 600)]);
        $photo = $this->venue->photos()->firstOrFail();

        $this->actingAs($this->admin)->put(route('admin.venues.photos.update', [$this->venue, $photo]), ['caption' => 'Tampak depan'])
            ->assertSessionHasNoErrors();
        $this->assertSame('Tampak depan', $photo->fresh()->caption);

        $this->actingAs($this->admin)->put(route('admin.venues.photos.update', [$this->venue, $photo]), ['caption' => ''])
            ->assertSessionHasNoErrors();
        $this->assertNull($photo->fresh()->caption);

        $this->actingAs($this->admin)->put(route('admin.venues.photos.update', [$this->venue, $photo]), ['caption' => str_repeat('x', 81)])
            ->assertSessionHasErrors('caption');
    }

    public function test_photos_can_be_reordered(): void
    {
        $this->upload([$this->jpeg(800, 600, 'a.jpg'), $this->jpeg(800, 600, 'b.jpg'), $this->jpeg(800, 600, 'c.jpg')]);
        [$first, $second, $third] = $this->venue->photos()->get()->all();

        $this->actingAs($this->admin)->patch(route('admin.venues.photos.move', [$this->venue, $third]), ['direction' => 'up']);
        $this->assertSame([$first->id, $third->id, $second->id], $this->venue->photos()->pluck('id')->all());

        // Foto paling atas tidak bisa naik lagi.
        $this->actingAs($this->admin)->patch(route('admin.venues.photos.move', [$this->venue, $first]), ['direction' => 'up']);
        $this->assertSame([$first->id, $third->id, $second->id], $this->venue->photos()->pluck('id')->all());

        $this->actingAs($this->admin)->patch(route('admin.venues.photos.move', [$this->venue, $first]), ['direction' => 'sideways'])
            ->assertSessionHasErrors('direction');
    }

    public function test_deleting_photo_removes_files_and_renumbers(): void
    {
        $this->upload([$this->jpeg(800, 600, 'a.jpg'), $this->jpeg(800, 600, 'b.jpg')]);
        [$first, $second] = $this->venue->photos()->get()->all();
        $thumb = app(ImageCompressionService::class)->thumbPath($first->path);

        $this->actingAs($this->admin)->delete(route('admin.venues.photos.destroy', [$this->venue, $first]))->assertSessionHas('success');

        Storage::disk('public')->assertMissing($first->path);
        Storage::disk('public')->assertMissing($thumb);
        $this->assertNull(VenuePhoto::find($first->id));
        $this->assertSame(0, $second->fresh()->sort);
    }

    public function test_bundled_assets_are_never_deleted_from_disk(): void
    {
        $photo = $this->venue->photos()->create(['path' => 'images/hero-arena.jpg', 'sort' => 0]);
        $this->assertFalse($photo->isUploaded());
        $this->assertSame(asset('images/hero-arena.jpg'), $photo->url);

        $this->actingAs($this->admin)->delete(route('admin.venues.photos.destroy', [$this->venue, $photo]));
        $this->assertNull(VenuePhoto::find($photo->id));
        $this->assertFileExists(public_path('images/hero-arena.jpg'));
    }

    public function test_photo_of_another_venue_is_not_accessible(): void
    {
        $other = Venue::where('id', '!=', $this->venue->id)->firstOrFail();
        $foreign = $other->photos()->create(['path' => 'images/hero-arena.jpg', 'sort' => 0]);

        $this->actingAs($this->admin)->delete(route('admin.venues.photos.destroy', [$this->venue, $foreign]))->assertNotFound();
        $this->assertNotNull(VenuePhoto::find($foreign->id));
    }

    public function test_customer_cannot_manage_gallery(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)->post(route('admin.venues.photos.store', $this->venue), ['photos' => [$this->jpeg(800, 600)]])
            ->assertStatus(403);
        $this->assertSame(0, $this->venue->photos()->count());
    }

    public function test_deleting_venue_removes_gallery_files(): void
    {
        $this->upload([$this->jpeg(800, 600)]);
        $photo = $this->venue->photos()->firstOrFail();
        $thumb = app(ImageCompressionService::class)->thumbPath($photo->path);

        $this->actingAs($this->admin)->delete(route('admin.venues.destroy', $this->venue));

        Storage::disk('public')->assertMissing($photo->path);
        Storage::disk('public')->assertMissing($thumb);
    }

    public function test_public_gallery_uses_uploaded_photos_with_thumbnails(): void
    {
        $this->upload([$this->jpeg(1200, 800, 'a.jpg'), $this->jpeg(1200, 800, 'b.jpg')]);
        $photo = $this->venue->photos()->firstOrFail();

        $this->get(route('venues.show', $this->venue->slug))
            ->assertOk()
            ->assertSee(asset('storage/'.$photo->path), false)
            ->assertSee($photo->thumb_url, false);
    }

    public function test_admin_venue_page_renders_gallery_modal(): void
    {
        $this->upload([$this->jpeg(800, 600)]);

        $this->actingAs($this->admin)->get(route('admin.venues.index'))
            ->assertOk()
            ->assertSee('modal-gallery-venue-'.$this->venue->id, false)
            ->assertSee('name="photos[]"', false);
    }
}
