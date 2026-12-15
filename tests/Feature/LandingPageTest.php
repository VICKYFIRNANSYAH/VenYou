<?php

namespace Tests\Feature;

use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Beranda dapat dibuka.
     */
    public function test_landing_page_shows_top_rated_venues(): void
    {
        $this->seed(VenueSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Rating Tertinggi');
        $response->assertSee('Arena Futsal Sungkono');
        $response->assertSee('GOR Badminton Gayungan');
        $response->assertSee('Hoops Basketball MERR');
    }
}
