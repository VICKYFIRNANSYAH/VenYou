<?php

namespace Tests\Feature;

use Tests\TestCase;

class FaqPageTest extends TestCase
{
    public function test_halaman_faq_dapat_diakses(): void
    {
        $response = $this->get(route('faq.index'));

        $response->assertStatus(200);
        $response->assertSee('Pertanyaan yang Sering Diajukan');
        $response->assertSee('Pemesanan');
        $response->assertSee('Pembayaran');
        $response->assertSee('Payment Gateway');
        $response->assertSee('anti-dobel booking');
        $response->assertSee('guest checkout');
    }

    public function test_navbar_memiliki_tautan_ke_halaman_faq(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('faq.index'));
    }
}
