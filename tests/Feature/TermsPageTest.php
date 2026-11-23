<?php

namespace Tests\Feature;

use Tests\TestCase;

class TermsPageTest extends TestCase
{
    public function test_halaman_syarat_dan_ketentuan_dapat_diakses(): void
    {
        $response = $this->get(route('terms'));

        $response->assertStatus(200);
        $response->assertSee('Syarat & Ketentuan VenYou', false);
        $response->assertSee('Ketentuan Umum & Definisi', false);
        $response->assertSee('Hold Window');
        $response->assertSee('Surabaya');
        $response->assertSee('Pembayaran & Biaya', false);
        $response->assertDontSee('Terakhir diperbarui');
        $response->assertDontSee('QRIS Dinamis');
    }
}
