<?php

namespace Tests\Unit;

use App\Support\GoogleMapsLocation;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Pembacaan koordinat dari input admin: koordinat desimal, format derajat, dan berbagai bentuk tautan Google Maps.
 */
class GoogleMapsLocationTest extends TestCase
{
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

    public function test_only_https_google_urls_may_be_fetched(): void
    {
        $this->assertTrue(GoogleMapsLocation::isAllowedUrl('https://maps.app.goo.gl/AbC'));
        $this->assertTrue(GoogleMapsLocation::isAllowedUrl('https://www.google.co.id/maps/place/X'));
        $this->assertFalse(GoogleMapsLocation::isAllowedUrl('http://www.google.com/maps'));
        $this->assertFalse(GoogleMapsLocation::isAllowedUrl('https://google.com.evil.test/maps'));
        $this->assertFalse(GoogleMapsLocation::isAllowedUrl('https://127.0.0.1/admin'));
        $this->assertFalse(GoogleMapsLocation::isAllowedUrl('https://google.ev.io/maps'));
        $this->assertTrue(GoogleMapsLocation::isAllowedUrl('https://maps.google.com/?q=1,2'));
    }
}
