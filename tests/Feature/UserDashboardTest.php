<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Venue;
use App\Services\BookingService;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class UserDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_user_dashboard_redirects_authenticated_user_to_unified_profile(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route('profile.edit'));
    }

    public function test_user_profile_displays_authenticated_user_info_and_tabs(): void
    {
        $user = User::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertStatus(200);
        $response->assertSee('Andi Pratama');
        $response->assertSee('andi@example.com');
        $response->assertSee('Profil &amp; Keamanan', false);
        $response->assertSee('Riwayat Booking');
    }

    public function test_user_profile_renders_booking_history_tab(): void
    {
        $user = User::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('profile.edit', ['tab' => 'pesanan']));

        $response->assertStatus(200);
        $response->assertSee('Total Booking');
        $response->assertSee('Jadwal Mendatang');
        $response->assertSee('Belum ada riwayat booking');
    }

    public function test_user_can_update_profile_info_without_changing_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Budi Baru',
            'email' => 'budi.baru@example.com',
            'phone' => '087546328999',
            'current_password' => '',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('profile.edit', ['tab' => 'profil']));
        $response->assertSessionHas('success', 'Profil berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Budi Baru', $user->name);
        $this->assertSame('budi.baru@example.com', $user->email);
        $this->assertSame('087546328999', $user->phone);
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_user_can_update_password_with_valid_current_password(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('oldpassword123'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'current_password' => 'oldpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('profile.edit', ['tab' => 'profil']));

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_user_can_remove_avatar_photo(): void
    {
        $user = User::factory()->create([
            'avatar' => 'avatars/dummy.jpg',
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'remove_avatar' => '1',
        ]);

        $response->assertRedirect(route('profile.edit', ['tab' => 'profil']));

        $user->refresh();
        $this->assertNull($user->avatar);
    }

    public function test_user_profile_booking_history_links_use_valid_signed_urls(): void
    {
        $this->seed(VenueSeeder::class);
        $court = Venue::where('slug', 'arena-futsal-sungkono-surabaya')->firstOrFail()->courts()->firstOrFail();

        $user = User::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi.booking@example.com',
            'phone' => '081234567890',
        ]);

        $booking = app(BookingService::class)->createBooking(
            $court,
            now()->addDay(),
            10,
            1,
            [
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
            ],
            $user->id,
        );

        $response = $this->actingAs($user)->get(route('profile.edit', ['tab' => 'pesanan']));
        $response->assertStatus(200);

        preg_match('/href="([^"]*\/booking\/'.preg_quote($booking->code, '/').'[^"]*)"/', $response->getContent(), $matches);
        $this->assertNotEmpty($matches[1] ?? null);

        $signedPath = html_entity_decode($matches[1], ENT_QUOTES);
        $this->assertStringContainsString('signature=', $signedPath);

        $this->actingAs($user)->get($signedPath)->assertStatus(200)->assertSee($booking->code);
    }

    public function test_checkout_prefills_user_phone_and_show_skips_passive_poll_without_payment(): void
    {
        $this->seed(VenueSeeder::class);
        $court = Venue::where('slug', 'arena-futsal-sungkono-surabaya')->firstOrFail()->courts()->firstOrFail();

        $user = User::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '081298765432',
        ]);

        $checkout = $this->actingAs($user)->get(route('booking.checkout', [
            'court_id' => $court->id,
            'date' => now()->addDay()->toDateString(),
            'start_hour' => 11,
            'duration' => 1,
        ]));

        $checkout->assertStatus(200);
        $checkout->assertSee('value="081298765432"', false);

        $booking = app(BookingService::class)->createBooking(
            $court,
            now()->addDay(),
            11,
            1,
            [
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
            ],
            $user->id,
        );

        $show = $this->actingAs($user)->get(URL::signedRoute('booking.show', ['booking' => $booking->code]));
        $show->assertStatus(200);
        $show->assertDontSee('Rekonsiliasi pasif: hanya periksa ke gateway');
    }
}
