<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Endpoint admin untuk membaca titik lokasi venue: koordinat langsung, shortlink, dan pembatasan domain.
 */
class VenueLocationResolveTest extends TestCase
{
    use RefreshDatabase;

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
