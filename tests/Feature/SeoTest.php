<?php

namespace Tests\Feature;

use App\Models\Venue;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_production_diberi_noindex_dan_robots_tidak_memblokir(): void
    {
        $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow:', false)
            ->assertDontSee('Sitemap:', false);

        $this->get('/sitemap.xml')->assertOk()->assertDontSee('<loc>', false);
    }

    public function test_production_boleh_diindeks_dengan_robots_dan_sitemap(): void
    {
        $this->app['env'] = 'production';

        $this->get('/')->assertHeaderMissing('X-Robots-Tag');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin', false)
            ->assertSee('Sitemap: https://venyou.or.id/sitemap.xml', false);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>https://venyou.or.id/venues</loc>', false);
    }

    public function test_sitemap_production_memuat_venue_aktif_saja(): void
    {
        $this->seed(VenueSeeder::class);

        $aktif = Venue::query()->orderBy('id')->first();
        $nonaktif = Venue::query()->orderByDesc('id')->first();
        $nonaktif->update(['is_active' => false]);

        $this->app['env'] = 'production';

        $this->get('/sitemap.xml')
            ->assertSee('/venues/'.$aktif->slug, false)
            ->assertDontSee('/venues/'.$nonaktif->slug, false);
    }

    public function test_canonical_selalu_menunjuk_domain_production(): void
    {
        $this->get('/venues')->assertSee('<link rel="canonical" href="https://venyou.or.id/venues">', false);
    }
}
