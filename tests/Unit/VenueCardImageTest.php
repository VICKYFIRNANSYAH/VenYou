<?php

namespace Tests\Unit;

use App\Models\Venue;
use Tests\TestCase;

/**
 * Gambar bawaan venue memakai varian kartu 640x480 yang ringan, bukan JPG aslinya.
 */
class VenueCardImageTest extends TestCase
{
    public function test_default_venue_images_use_the_lightweight_card_variant(): void
    {
        foreach (['futsal', 'badminton', 'basket', 'minisoccer'] as $sport) {
            $venue = new Venue(['image' => "images/venue-{$sport}.jpg"]);

            $this->assertStringEndsWith("/images/venue-{$sport}-card.webp", $venue->thumb_url);
            $this->assertFileExists(public_path("images/venue-{$sport}-card.webp"));
        }
    }

    public function test_images_without_a_card_variant_fall_back_to_the_original(): void
    {
        $venue = new Venue(['image' => 'images/hero-arena.jpg']);

        $this->assertStringEndsWith('/images/hero-arena.jpg', $venue->thumb_url);
    }

    public function test_hero_mobile_variants_exist(): void
    {
        foreach (['hero-soccer-sunny', 'hero-court-sunny', 'hero-badminton-sunny'] as $name) {
            $this->assertFileExists(public_path("images/{$name}-768.webp"));
        }
    }
}
