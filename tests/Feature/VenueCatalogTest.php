<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Venue;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VenueCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(VenueSeeder::class);
    }

    public function test_catalog_page_can_be_rendered(): void
    {
        $this->get(route('venues.index'))
            ->assertOk()
            ->assertSee('Cari lapangan')
            ->assertSee('Filter dan urutan')
            ->assertSee('Arena Futsal Pro Surabaya')
            ->assertSee('GOR Badminton Jaya Utama')
            ->assertSee('Hoops Basketball Arena')
            ->assertSee('Kenjeran Mini Soccer Park');
    }

    public function test_catalog_can_filter_by_sport_keyword_and_city(): void
    {
        $this->get(route('venues.index', ['sport' => 'badminton']))
            ->assertOk()
            ->assertSee('GOR Badminton Jaya Utama')
            ->assertDontSee('Kenjeran Mini Soccer Park');

        $this->get(route('venues.index', ['q' => 'Kenjeran']))
            ->assertOk()
            ->assertSee('Kenjeran Mini Soccer Park')
            ->assertDontSee('GOR Badminton Jaya Utama');

        $this->get(route('venues.index', ['city' => 'malang']))
            ->assertOk()
            ->assertSee('Viva Sport Hall Malang')
            ->assertDontSee('GOR Badminton Jaya Utama');
    }

    public function test_catalog_ignores_invalid_input_instead_of_failing(): void
    {
        foreach ([
            ['date' => 'abc'],
            ['date' => '1999-01-01'],
            ['q' => ['x']],
            ['sport' => ['x']],
            ['max_price' => 'abc'],
            ['duration' => '999'],
            ['sort' => "';DROP TABLE venues"],
            ['start_hour' => '99:99'],
        ] as $query) {
            $this->get(route('venues.index', $query))->assertOk()->assertSee('Arena Futsal Pro Surabaya');
        }
    }

    public function test_catalog_sorts_venues_by_distance_from_user_location(): void
    {
        $venue = Venue::where('slug', 'hoops-basketball-arena-surabaya')->firstOrFail();
        $query = ['lat' => $venue->latitude, 'lng' => $venue->longitude, 'sort' => 'nearest'];

        $response = $this->get(route('venues.index', $query))->assertOk()->assertSee('0,0 km');
        $this->assertSame($venue->id, $response->viewData('venues')->first()->id);

        // Koordinat tidak valid diabaikan, halaman tetap tampil tanpa jarak.
        $this->get(route('venues.index', ['lat' => 'abc', 'lng' => 999, 'sort' => 'nearest']))->assertOk()->assertDontSee(' km</span>', false);
    }

    public function test_catalog_shows_real_availability_for_the_chosen_slot(): void
    {
        $tomorrow = now()->addDay()->toDateString();
        $query = ['date' => $tomorrow, 'start_hour' => '19:00', 'duration' => 1];

        $this->get(route('venues.index', $query))->assertOk()->assertDontSee('Penuh 19:00');

        $venue = Venue::where('slug', 'hoops-basketball-arena-surabaya')->first();
        $this->makeBooking($venue->courts->first(), $tomorrow, 19, 1);

        $this->get(route('venues.index', $query))->assertOk()->assertSee('Penuh 19:00');

        // Filter "hanya yang masih kosong" menyembunyikan venue yang penuh pada jam itu
        $this->get(route('venues.index', $query + ['available' => 1]))
            ->assertOk()
            ->assertDontSee('Hoops Basketball Arena')
            ->assertSee('Arena Futsal Pro Surabaya');
    }

    public function test_catalog_shows_total_price_for_longer_duration(): void
    {
        $this->get(route('venues.index', ['duration' => 2]))
            ->assertOk()
            ->assertSee('Total 2 jam: Rp 240.000');
    }

    public function test_venue_detail_page_shows_courts_and_slots(): void
    {
        $date = now()->addDay()->toDateString();

        $this->get(route('venues.show', ['venue' => 'arena-futsal-pro-surabaya', 'date' => $date]))
            ->assertOk()
            ->assertSee('Arena Futsal Pro Surabaya')
            ->assertSee('Lapangan 1 (Interlock Pro)')
            ->assertSee('Interlock Vinyl 8mm (Standar BFA)')
            ->assertSee('Buka di Google Maps')
            ->assertSee('maps.google.com')
            ->assertSee('booking/checkout', false);
    }

    public function test_venue_detail_marks_booked_hours_in_the_timetable(): void
    {
        $date = now()->addDay()->toDateString();
        $court = Venue::where('slug', 'arena-futsal-pro-surabaya')->first()->courts->first();
        $this->makeBooking($court, $date, 19, 2);

        $html = $this->get(route('venues.show', ['venue' => 'arena-futsal-pro-surabaya', 'date' => $date]))
            ->assertOk()
            ->getContent();

        // 19:00-21:00 pada lapangan pertama => dua sel penuh
        $this->assertSame(2, substr_count($html, 'tt-booked" data-cell')); // legenda tidak ikut terhitung
    }

    public function test_venue_detail_shows_gallery_rules_reviews_and_embedded_map(): void
    {
        $this->get(route('venues.show', 'arena-futsal-pro-surabaya'))
            ->assertOk()
            ->assertSee('Kompleks venue')
            ->assertSee('Aturan venue')
            ->assertSee('Datang 10 menit sebelum jadwal')
            ->assertSee('Ulasan pemain')
            ->assertSee('Rizky A.')
            ->assertSee('<iframe', false)
            ->assertSee('maps.google.com')
            ->assertSee('Buka di Google Maps');
    }

    public function test_venue_detail_preselects_the_range_chosen_in_the_catalog(): void
    {
        $date = now()->addDay()->toDateString();

        $this->get(route('venues.show', ['venue' => 'arena-futsal-pro-surabaya', 'date' => $date, 'start_hour' => '19:00', 'duration' => 2]))
            ->assertOk()
            ->assertSee('data-preselect', false)
            ->assertSee('"start":19', false)
            ->assertSee('"duration":2', false);

        $this->get(route('venues.show', ['venue' => 'arena-futsal-pro-surabaya', 'date' => $date]))
            ->assertOk()
            ->assertDontSee('data-preselect', false);
    }

    public function test_detail_page_only_offers_the_next_seven_days(): void
    {
        $html = $this->get(route('venues.show', 'arena-futsal-pro-surabaya'))->assertOk()->getContent();

        $this->assertSame(7, preg_match_all('/href="[^"]*date=[0-9]{4}-[0-9]{2}-[0-9]{2}#jadwal"/', $html));
    }

    public function test_dates_beyond_the_booking_window_fall_back_to_today(): void
    {
        $far = now()->addDays(10)->toDateString();

        $this->get(route('venues.index', ['date' => $far]))->assertOk()->assertSee(now()->format('Y-m-d'), false)->assertDontSee($far, false);
        $this->get(route('venues.show', ['venue' => 'arena-futsal-pro-surabaya', 'date' => $far]))->assertOk()->assertDontSee('date='.$far, false);
    }

    public function test_catalog_cards_do_not_embed_a_map(): void
    {
        $this->get(route('venues.index'))->assertOk()->assertDontSee('Lihat posisi di peta')->assertDontSee('<iframe', false);
    }

    public function test_menu_is_named_venue_and_pages_have_no_decorative_eyebrow_labels(): void
    {
        $response = $this->get(route('venues.index'))->assertOk();

        $response->assertSee('Venue')->assertDontSee('Katalog Venue');
        $this->get('/')->assertOk()->assertDontSee('Explore. Book. Play.')->assertDontSee('Alur Pemesanan');
    }

    public function test_catalog_search_has_duration_choice(): void
    {
        $this->get(route('venues.index'))
            ->assertOk()
            ->assertSee('name="duration"', false)
            ->assertSee('3 jam');
    }

    public function test_venue_detail_survives_invalid_date_and_returns_404_for_unknown_slug(): void
    {
        $this->get(route('venues.show', ['venue' => 'arena-futsal-pro-surabaya', 'date' => 'bukan-tanggal']))->assertOk();
        $this->get('/venues/slug-tidak-valid-xyz')->assertNotFound();
        $this->get('/venues/..%2F..%2Fetc%2Fpasswd')->assertNotFound();
    }

    public function test_catalog_renders_sport_tabs_and_venue_cards(): void
    {
        $this->get(route('venues.index'))
            ->assertOk()
            ->assertSee('Cari lapangan')
            ->assertSee('name="sport" value="mini-soccer"', false)
            ->assertSee('Arena Futsal Pro Surabaya')
            ->assertSee('Lihat jadwal');
    }

    private function makeBooking(Court $court, string $date, int $startHour, int $duration): Booking
    {
        return Booking::create([
            'code' => 'VY-TEST-'.strtoupper(substr(md5(uniqid('', true)), 0, 5)),
            'court_id' => $court->id,
            'customer_name' => 'Penguji',
            'customer_phone' => '081234567890',
            'customer_email' => 'uji@example.test',
            'booking_date' => $date,
            'start_time' => sprintf('%02d:00:00', $startHour),
            'end_time' => sprintf('%02d:00:00', $startHour + $duration),
            'duration_hours' => $duration,
            'total_amount' => $court->price_per_hour * $duration,
            'status' => Booking::STATUS_CONFIRMED,
        ]);
    }
}
