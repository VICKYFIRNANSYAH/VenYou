<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContactPageTest extends TestCase
{
    public function test_contact_page_can_be_rendered(): void
    {
        $response = $this->get(route('contact.index'));

        $response->assertStatus(200);
        $response->assertSee('Hubungi Tim VenYou');
        $response->assertSee('Kirim Pesan');
        $response->assertSee('WhatsApp Customer Care');
        $response->assertSee('support@venyou.id');
        $response->assertSee('Surabaya, Sidoarjo, dan Malang Raya');
    }

    public function test_navbar_contains_beranda_venue_faq_kontak(): void
    {
        $response = $this->get(route('contact.index'));

        $response->assertStatus(200);
        $response->assertSee('Beranda');
        $response->assertSee('Venue');
        $response->assertSee('FAQ');
        $response->assertSee('Kontak');
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->from(route('contact.index'))->post(route('contact.send'), []);

        $response->assertRedirect(route('contact.index'));
        $response->assertSessionHasErrors(['name', 'email', 'topic', 'message']);
    }

    public function test_contact_form_submits_successfully(): void
    {
        $response = $this->from(route('contact.index'))->post(route('contact.send'), [
            'name' => 'Budi Pratama',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'topic' => 'booking',
            'message' => 'Halo tim VenYou, saya ingin menanyakan ketersediaan lapangan malam ini.',
        ]);

        $response->assertRedirect(route('contact.index'));
        $response->assertSessionHas('success');
    }
}
