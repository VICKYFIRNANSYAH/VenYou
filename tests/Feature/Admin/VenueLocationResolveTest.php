<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Support\GoogleMapsLocation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Pembacaan titik lokasi venue dari input admin (koordinat atau tautan Google Maps).
 */
class VenueLocationResolveTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{0: string, 1: float, 2: float}> */
    public static function inputs(): array
    {
        return [
            'koordinat diketik' => ['-7.2458, 112.7378', -7.2458, 112.7378],
            'koordinat tanpa koma' => ['-7.2458 112.7378', -7.2458, 112.7378],
            'pin tempat, bukan kamera' => ['https://www.google.com/maps/place/Tugu+Pahlawan/@-7.2400,112.7300,17z/data=!3m1!4b1!4m6!3m5!1s0x2dd7f9!8m2!3d-7.2458!4d112.7378!16s', -7.2458, 112.7378],
            'query ter-encode (%2C)' => ['https://www.google.com/maps/search/?api=1&query=-7.2458%2C112.7378', -7.2458, 112.7378],
            'q biasa' => ['https://maps.google.com/?q=-7.2458,112.7378', -7.2458, 112.7378],
            'format derajat (DMS)' => ["7°14'44.9\"S 112°44'16.1\"E", -7.2458056, 112.7378056],
            'tautan rute memakai tujuan' => ['https://www.google.com/maps/dir/-7.3000,112.7000/-7.2458,112.7378/@-7.27,112.72,14z', -7.2458, 112.7378],
            'koordinat terbalik ditukar' => ['112.7378, -7.2458', -7.2458, 112.7378],
        ];
    }

    #[DataProvider('inputs')]
    public function test_parser_reads_the_location_pin(string $input, float $lat, float $lng): void
    {
        $coords = GoogleMapsLocation::parse($input);

        $this->assertNotNull($coords, "Gagal membaca: {$input}");
        $this->assertEqualsWithDelta($lat, $coords['lat'], 0.00001);
        $this->assertEqualsWithDelta($lng, $coords['lng'], 0.00001);
    }

    public function test_parser_rejects_impossible_coordinates(): void
    {
        $this->assertNull(GoogleMapsLocation::parse('195.1, 200.2'));
        $this->assertNull(GoogleMapsLocation::parse('bukan koordinat'));
        $this->assertNull(GoogleMapsLocation::parse('0, 0'));
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => 'active']);
    }

    public function test_endpoint_returns_coordinates_for_a_place_link(): void
    {
        Http::fake();

        $this->actingAs($this->admin())
            ->postJson(route('admin.venues.resolve-location'), ['url' => 'https://www.google.com/maps/place/X/@-7.24,112.73,17z/data=!3d-7.2458!4d112.7378'])
            ->assertOk()
            ->assertJson(['success' => true, 'lat' => -7.2458, 'lng' => 112.7378]);

        Http::assertNothingSent(); // tidak perlu membuka jaringan bila koordinat sudah ada
    }

    public function test_shortlink_is_followed_through_several_redirects(): void
    {
        Http::fake([
            'maps.app.goo.gl/*' => Http::response('', 302, ['Location' => 'https://www.google.com/maps?ftid=0x2dd7f9']),
            'www.google.com/maps?ftid=*' => Http::response('', 302, ['Location' => '/maps/place/Tugu/@-7.24,112.73,17z/data=!3d-7.2458!4d112.7378']),
        ]);

        $this->actingAs($this->admin())
            ->postJson(route('admin.venues.resolve-location'), ['url' => 'https://maps.app.goo.gl/AbCdEf123'])
            ->assertOk()
            ->assertJson(['success' => true, 'lat' => -7.2458, 'lng' => 112.7378]);

        Http::assertSentCount(2);
    }

    public function test_server_never_fetches_non_google_urls(): void
    {
        Http::fake();

        $this->actingAs($this->admin())
            ->postJson(route('admin.venues.resolve-location'), ['url' => 'http://127.0.0.1:8080/admin'])
            ->assertStatus(422);

        $this->actingAs($this->admin())
            ->postJson(route('admin.venues.resolve-location'), ['url' => 'https://evil.example.com/maps'])
            ->assertStatus(422);

        Http::assertNothingSent();
    }

    public function test_redirect_leaving_google_is_not_followed(): void
    {
        Http::fake([
            'maps.app.goo.gl/*' => Http::response('', 302, ['Location' => 'https://evil.example.com/next']),
            '*' => Http::response('', 200),
        ]);

        $this->actingAs($this->admin())
            ->postJson(route('admin.venues.resolve-location'), ['url' => 'https://maps.app.goo.gl/AbCdEf123'])
            ->assertNotFound();

        Http::assertSentCount(1);
    }
}
