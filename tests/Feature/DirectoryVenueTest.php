<?php

namespace Tests\Feature;

use App\Models\Venue;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DirectoryVenueTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_partner_venue_is_listed_without_price_or_booking(): void
    {
        $this->seed(VenueSeeder::class);
        $venue = Venue::where('slug', 'arena-futsal-sungkono-surabaya')->firstOrFail();
        $court = $venue->courts->first();
        $venue->forceFill(['is_partner' => false])->save();

        $this->get(route('venues.index', ['q' => 'Sungkono']))
            ->assertOk()
            ->assertSee('Info lokasi saja')
            ->assertDontSee('Belum mitra')
            ->assertDontSee('Rp 90.000');

        $this->get(route('venues.show', $venue->slug))
            ->assertOk()
            ->assertSee('Pemesanan dan pembayaran lewat')
            ->assertDontSee('Belum mitra')
            ->assertSee('Buka di Google Maps')
            ->assertDontSee('data-timetable', false);

        $query = ['court_id' => $court->id, 'date' => now()->addDay()->toDateString(), 'start_hour' => 19, 'duration' => 1];
        $this->get(route('booking.checkout', $query))->assertRedirect();
        $this->post(route('booking.store'), $query + ['customer_name' => 'Budi', 'customer_phone' => '081200000000', 'customer_email' => 'budi@example.test', 'agree' => '1']);
        $this->assertDatabaseCount('bookings', 0);
    }
}
