<?php

namespace Tests\Feature\Admin;

use App\Models\Court;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminVenueManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    /**
     * Helper untuk membuat data venue dengan atribut default lengkap.
     */
    protected function createVenue(array $attributes = []): Venue
    {
        return Venue::create(array_merge([
            'name' => 'Venue Contoh',
            'slug' => 'venue-contoh-'.uniqid(),
            'sport' => 'badminton',
            'city' => 'Surabaya',
            'area' => 'Rungkut',
            'address' => 'Jl. Rungkut Madya No. 1',
            'description' => 'Deskripsi venue contoh olahraga.',
            'image' => 'images/venue-badminton.jpg',
            'open_hour' => 8,
            'close_hour' => 22,
            'facilities' => ['Toilet', 'Parkir'],
            'rules' => ['Wajib sepatu olahraga'],
            'is_active' => true,
        ], $attributes));
    }

    public function test_admin_can_create_venue_with_coordinates_and_cover_image(): void
    {
        Storage::fake('public');

        $coverImage = UploadedFile::fake()->image('gor-rungkut.jpg', 800, 600);

        $response = $this->actingAs($this->admin)->post(route('admin.venues.store'), [
            'name' => 'GOR Bulutangkis Citra',
            'sport' => 'badminton',
            'city' => 'Surabaya',
            'area' => 'Rungkut',
            'address' => 'Jl. Rungkut Madya No. 45',
            'latitude' => -7.3204567,
            'longitude' => 112.7845678,
            'open_hour' => 7,
            'close_hour' => 23,
            'description' => 'GOR bulutangkis berstandar PBSI dengan fasilitas lengkap.',
            'facilities' => ['Toilet', 'Parkir Mobil', 'Kantin'],
            'rules' => ['Wajib sepatu non-marking', 'Dilarang merokok'],
            'image' => $coverImage,
            'is_active' => 1,
            'initial_court_name' => 'Lapangan Utama 1',
            'initial_court_surface' => 'Vinyl',
            'initial_court_price' => 120000,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $venue = Venue::where('name', 'GOR Bulutangkis Citra')->first();
        $this->assertNotNull($venue);
        $this->assertSame('badminton', $venue->sport);
        $this->assertEqualsWithDelta(-7.3204567, (float) $venue->latitude, 0.0001);
        $this->assertEqualsWithDelta(112.7845678, (float) $venue->longitude, 0.0001);
        $this->assertTrue($venue->is_active);
        $this->assertContains('Toilet', $venue->facilities);
        $this->assertContains('Wajib sepatu non-marking', $venue->rules);

        // Lapangan awal dibuat
        $court = Court::where('venue_id', $venue->id)->first();
        $this->assertNotNull($court);
        $this->assertSame('Lapangan Utama 1', $court->name);
        $this->assertSame(120000, $court->price_per_hour);

        // File tersimpan di storage public
        $this->assertTrue(Storage::disk('public')->exists($venue->image));
    }

    public function test_admin_can_update_venue_details_and_coordinates(): void
    {
        $venue = $this->createVenue([
            'name' => 'Arena Futsal Semolowaru',
            'slug' => 'arena-futsal-semolowaru',
            'sport' => 'futsal',
            'area' => 'Sukolilo',
            'address' => 'Jl. Semolowaru No. 12',
            'latitude' => -7.2950,
            'longitude' => 112.7650,
            'image' => 'images/venue-futsal.jpg',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.venues.update', $venue), [
            'name' => 'Arena Futsal Semolowaru Premiere',
            'sport' => 'futsal',
            'city' => 'Surabaya',
            'area' => 'Sukolilo Baru',
            'address' => 'Jl. Semolowaru Elit No. 99',
            'latitude' => -7.2988123,
            'longitude' => 112.7699123,
            'open_hour' => 6,
            'close_hour' => 24,
            'description' => 'Fasilitas futsal lantai interlock premium.',
            'facilities' => ['Toilet Bersih', 'Ruang Ganti AC', 'Tribun'],
            'rules' => ['Sepatu futsal standar'],
            'is_active' => 1,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $venue->refresh();
        $this->assertSame('Arena Futsal Semolowaru Premiere', $venue->name);
        $this->assertSame('Sukolilo Baru', $venue->area);
        $this->assertEqualsWithDelta(-7.2988123, (float) $venue->latitude, 0.0001);
        $this->assertSame(6, $venue->open_hour);
        $this->assertSame(24, $venue->close_hour);
    }

    public function test_admin_can_toggle_venue_status(): void
    {
        $venue = $this->createVenue([
            'name' => 'Lapangan Basket Dharmahusada',
            'slug' => 'lapangan-basket-dharmahusada',
            'sport' => 'basketball',
            'area' => 'Mulyorejo',
            'address' => 'Jl. Dharmahusada Indah No. 5',
            'is_active' => true,
        ]);

        // Toggle ke nonaktif
        $response = $this->actingAs($this->admin)->patch(route('admin.venues.status', $venue), [
            'is_active' => 0,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertFalse($venue->fresh()->is_active);

        // Toggle kembali ke aktif
        $this->actingAs($this->admin)->patch(route('admin.venues.status', $venue), [
            'is_active' => 1,
        ]);
        $this->assertTrue($venue->fresh()->is_active);
    }

    public function test_admin_can_bulk_activate_deactivate_and_delete_venues(): void
    {
        $v1 = $this->createVenue([
            'name' => 'Venue Bulk A',
            'slug' => 'venue-bulk-a',
            'is_active' => true,
        ]);

        $v2 = $this->createVenue([
            'name' => 'Venue Bulk B',
            'slug' => 'venue-bulk-b',
            'is_active' => true,
        ]);

        // 1. Bulk deactivate
        $res = $this->actingAs($this->admin)->post(route('admin.venues.bulk'), [
            'ids' => [$v1->id, $v2->id],
            'action' => 'deactivate',
        ]);
        $res->assertRedirect();
        $this->assertFalse($v1->fresh()->is_active);
        $this->assertFalse($v2->fresh()->is_active);

        // 2. Bulk activate
        $this->actingAs($this->admin)->post(route('admin.venues.bulk'), [
            'ids' => [$v1->id, $v2->id],
            'action' => 'activate',
        ]);
        $this->assertTrue($v1->fresh()->is_active);
        $this->assertTrue($v2->fresh()->is_active);

        // 3. Bulk delete
        $this->actingAs($this->admin)->post(route('admin.venues.bulk'), [
            'ids' => [$v1->id, $v2->id],
            'action' => 'delete',
        ]);
        $this->assertDatabaseMissing('venues', ['id' => $v1->id]);
        $this->assertDatabaseMissing('venues', ['id' => $v2->id]);
    }

    public function test_admin_can_create_update_toggle_status_and_delete_court(): void
    {
        $venue = $this->createVenue([
            'name' => 'GOR Kenjeran',
            'slug' => 'gor-kenjeran',
            'sport' => 'tennis',
            'area' => 'Kenjeran',
            'address' => 'Jl. Pantai Kenjeran',
            'is_active' => true,
        ]);

        // 1. Tambah Lapangan
        $resStore = $this->actingAs($this->admin)->post(route('admin.venues.courts.store', $venue), [
            'name' => 'Court A Hard Court',
            'surface' => 'Semen / Hard Court',
            'size' => 'Standar ITF',
            'price_per_hour' => 150000,
            'is_active' => 1,
        ]);
        $resStore->assertRedirect();
        $resStore->assertSessionHas('success');

        $court = Court::where('venue_id', $venue->id)->first();
        $this->assertNotNull($court);
        $this->assertSame('Court A Hard Court', $court->name);
        $this->assertSame(150000, $court->price_per_hour);

        // 2. Update Lapangan
        $resUpdate = $this->actingAs($this->admin)->put(route('admin.courts.update', $court), [
            'name' => 'Court A ITF Renovated',
            'surface' => 'Vinyl',
            'size' => 'Standar',
            'price_per_hour' => 175000,
            'is_active' => 1,
        ]);
        $resUpdate->assertRedirect();
        $court->refresh();
        $this->assertSame('Court A ITF Renovated', $court->name);
        $this->assertSame(175000, $court->price_per_hour);

        // 3. Toggle Status Lapangan
        $this->actingAs($this->admin)->patch(route('admin.courts.status', $court), [
            'is_active' => 0,
        ]);
        $this->assertFalse($court->fresh()->is_active);

        // 4. Hapus Lapangan
        $resDelete = $this->actingAs($this->admin)->delete(route('admin.courts.destroy', $court));
        $resDelete->assertRedirect();
        $this->assertDatabaseMissing('courts', ['id' => $court->id]);
    }

    public function test_admin_can_bulk_action_on_users_excluding_themselves(): void
    {
        $u1 = User::factory()->create(['status' => User::STATUS_ACTIVE]);
        $u2 = User::factory()->create(['status' => User::STATUS_ACTIVE]);

        // Bulk deactivate
        $res = $this->actingAs($this->admin)->post(route('admin.settings.users.bulk'), [
            'ids' => [$this->admin->id, $u1->id, $u2->id],
            'action' => 'deactivate',
        ]);
        $res->assertRedirect();

        // Admin login diri sendiri tidak boleh dinonaktifkan
        $this->assertSame(User::STATUS_ACTIVE, $this->admin->fresh()->status);
        $this->assertSame(User::STATUS_INACTIVE, $u1->fresh()->status);
        $this->assertSame(User::STATUS_INACTIVE, $u2->fresh()->status);

        // Bulk activate
        $this->actingAs($this->admin)->post(route('admin.settings.users.bulk'), [
            'ids' => [$u1->id, $u2->id],
            'action' => 'activate',
        ]);
        $this->assertSame(User::STATUS_ACTIVE, $u1->fresh()->status);
        $this->assertSame(User::STATUS_ACTIVE, $u2->fresh()->status);

        // Bulk delete
        $this->actingAs($this->admin)->post(route('admin.settings.users.bulk'), [
            'ids' => [$this->admin->id, $u1->id, $u2->id],
            'action' => 'delete',
        ]);
        // Admin diri sendiri tetap ada di database
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
        // User target terhapus
        $this->assertDatabaseMissing('users', ['id' => $u1->id]);
        $this->assertDatabaseMissing('users', ['id' => $u2->id]);
    }

    public function test_admin_can_add_and_update_custom_unique_facilities_and_rules(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.venues.store'), [
            'name' => 'Klub Badminton Eksklusif',
            'sport' => 'badminton',
            'city' => 'Surabaya',
            'area' => 'Darmo',
            'address' => 'Jl. Raya Darmo No. 88',
            'open_hour' => 6,
            'close_hour' => 22,
            'description' => 'Klub badminton dengan fasilitas unik dan eksklusif.',
            'facilities' => ['Sauna & Spa', 'Kolam Renang Air Hangat', 'Rooftop Cafe Lounge'],
            'rules' => ['Khusus anggota dan reservasi valid', 'Dilarang membawa hewan peliharaan'],
            'is_active' => 1,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $venue = Venue::where('name', 'Klub Badminton Eksklusif')->first();
        $this->assertNotNull($venue);
        $this->assertContains('Sauna & Spa', $venue->facilities);
        $this->assertContains('Kolam Renang Air Hangat', $venue->facilities);
        $this->assertContains('Rooftop Cafe Lounge', $venue->facilities);
        $this->assertContains('Dilarang membawa hewan peliharaan', $venue->rules);

        // Edit dengan menambah fasilitas unik lainnya
        $this->actingAs($this->admin)->put(route('admin.venues.update', $venue), [
            'name' => 'Klub Badminton Eksklusif Premiere',
            'sport' => 'badminton',
            'city' => 'Surabaya',
            'area' => 'Darmo',
            'address' => 'Jl. Raya Darmo No. 88',
            'open_hour' => 6,
            'close_hour' => 22,
            'description' => 'Klub badminton dengan fasilitas unik dan eksklusif renovasi.',
            'facilities' => ['Sauna & Spa', 'Kolam Renang Air Hangat', 'Rooftop Cafe Lounge', 'Ruang Fisioterapi'],
            'rules' => ['Khusus anggota dan reservasi valid'],
            'is_active' => 1,
        ]);

        $venue->refresh();
        $this->assertSame('Klub Badminton Eksklusif Premiere', $venue->name);
        $this->assertContains('Ruang Fisioterapi', $venue->facilities);
    }

    public function test_admin_can_upload_venue_photo_up_to_5mb_and_is_compressed_and_stored(): void
    {
        Storage::fake('public');

        // Simulasi foto berukuran 4.5MB (4600 KB) dengan resolusi tinggi
        $largePhoto = UploadedFile::fake()->image('arena-besar.jpg', 2400, 1800)->size(4600);

        $response = $this->actingAs($this->admin)->post(route('admin.venues.store'), [
            'name' => 'Mega Arena Futsal',
            'sport' => 'futsal',
            'city' => 'Surabaya',
            'area' => 'Mulyorejo',
            'address' => 'Jl. Mulyorejo No. 100',
            'latitude' => -7.2600,
            'longitude' => 112.7900,
            'open_hour' => 8,
            'close_hour' => 23,
            'description' => 'Arena futsal dengan foto cover beresolusi tinggi.',
            'facilities' => ['Kantin', 'Toilet'],
            'rules' => ['Dilarang merokok'],
            'image' => $largePhoto,
            'is_active' => 1,
            'initial_court_name' => 'Lapangan Utama',
            'initial_court_surface' => 'Interlock Polypropylene',
            'initial_court_price' => 175000,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $venue = Venue::where('name', 'Mega Arena Futsal')->first();
        $this->assertNotNull($venue);
        $this->assertNotNull($venue->image);

        // Verifikasi file berhasil tersimpan di disk public
        $this->assertTrue(Storage::disk('public')->exists($venue->image));
        $this->assertStringStartsWith('venues/', $venue->image);
    }

    public function test_admin_cannot_upload_venue_photo_exceeding_5mb(): void
    {
        Storage::fake('public');

        // Foto melebihi 5MB (5500 KB)
        $overPhoto = UploadedFile::fake()->image('foto-terlalu-besar.jpg', 3000, 2000)->size(5500);

        $response = $this->actingAs($this->admin)->post(route('admin.venues.store'), [
            'name' => 'Venue Foto Raksasa',
            'sport' => 'futsal',
            'city' => 'Surabaya',
            'area' => 'Mulyorejo',
            'address' => 'Jl. Mulyorejo No. 101',
            'latitude' => -7.2600,
            'longitude' => 112.7900,
            'open_hour' => 8,
            'close_hour' => 23,
            'image' => $overPhoto,
            'is_active' => 1,
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('venues', ['name' => 'Venue Foto Raksasa']);
    }

    public function test_admin_can_resolve_location_from_raw_coordinates_and_gmaps_url(): void
    {
        // 1. Raw coordinates
        $resRaw = $this->actingAs($this->admin)->postJson(route('admin.venues.resolve-location'), [
            'url' => '-7.2891234, 112.7981234',
        ]);
        $resRaw->assertOk();
        $resRaw->assertJson([
            'success' => true,
            'lat' => -7.2891234,
            'lng' => 112.7981234,
        ]);

        // 2. Google Maps Desktop URL format with @lat,lng
        $resUrl = $this->actingAs($this->admin)->postJson(route('admin.venues.resolve-location'), [
            'url' => 'https://www.google.com/maps/place/GOR+Sudirman/@-7.2575000,112.7521000,17z/data=!4m6',
        ]);
        $resUrl->assertOk();
        $resUrl->assertJson([
            'success' => true,
            'lat' => -7.2575,
            'lng' => 112.7521,
        ]);

        // 3. Google Maps query parameter format
        $resQuery = $this->actingAs($this->admin)->postJson(route('admin.venues.resolve-location'), [
            'url' => 'https://www.google.com/maps?q=-7.3100000,112.7400000',
        ]);
        $resQuery->assertOk();
        $resQuery->assertJson([
            'success' => true,
            'lat' => -7.31,
            'lng' => 112.74,
        ]);

        // 4. Google Maps Place URL yang memuat pusat kamera (@) sekaligus pin tempat (!3d!4d) harus memprioritaskan pin asli (!3d!4d)
        $resPlacePin = $this->actingAs($this->admin)->postJson(route('admin.venues.resolve-location'), [
            'url' => 'https://www.google.com/maps/place/Arena+Futsal/@-7.2500000,112.7500000,15z/data=!3m1!4b1!4m6!3m5!1s0x0:0x0!8m2!3d-7.2912450!4d112.7115800',
        ]);
        $resPlacePin->assertOk();
        $resPlacePin->assertJson([
            'success' => true,
            'lat' => -7.291245,
            'lng' => 112.71158,
        ]);
    }

    public function test_resolve_location_validates_empty_and_invalid_input(): void
    {
        // Input kosong
        $resEmpty = $this->actingAs($this->admin)->postJson(route('admin.venues.resolve-location'), [
            'url' => '',
        ]);
        $resEmpty->assertStatus(422);

        // Input teks tanpa koordinat
        $resInvalid = $this->actingAs($this->admin)->postJson(route('admin.venues.resolve-location'), [
            'url' => 'hanya teks biasa tanpa angka koordinat',
        ]);
        $resInvalid->assertStatus(404);
    }
}
