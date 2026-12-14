<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    /**
     * Beranda dapat dibuka.
     */
    public function test_landing_page_shows_top_rated_venues(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Rating Tertinggi');
        $response->assertSee('Arena Futsal Pro Surabaya');
        $response->assertSee('Smash Badminton Center');
        $response->assertSee('Hoops Basketball Arena');
    }
}
