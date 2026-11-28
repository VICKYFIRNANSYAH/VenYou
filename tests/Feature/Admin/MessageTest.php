<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_formulir_kontak_publik_menyimpan_pesan_ke_database(): void
    {
        $payload = [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'phone' => '081234567890',
            'topic' => 'booking',
            'message' => 'Halo, ini pesan pengujian untuk reservasi lapangan.',
        ];

        $response = $this->post(route('contact.send'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'phone' => '081234567890',
            'topic' => 'booking',
            'is_read' => false,
        ]);
    }

    public function test_admin_dapat_melihat_daftar_pesan_masuk(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        ContactMessage::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '085712345678',
            'topic' => 'payment',
            'message' => 'Tolong cek konfirmasi pembayaran saya.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.messages.index'));

        $response->assertOk();
        $response->assertSee('Kotak Pesan');
        $response->assertSee('Siti Aminah');
        $response->assertSee('siti@example.com');
    }

    public function test_admin_dapat_melihat_detail_pesan_dan_otomatis_menandai_dibaca(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $message = ContactMessage::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'topic' => 'partnership',
            'message' => 'Ingin mendaftarkan venue saya ke platform VenYou.',
            'is_read' => false,
        ]);

        $this->assertFalse($message->is_read);

        $response = $this->actingAs($admin)->get(route('admin.messages.show', $message));

        $response->assertOk();
        $response->assertJson([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'is_read' => true,
        ]);

        $this->assertTrue($message->fresh()->is_read);
    }

    public function test_admin_dapat_mengubah_status_baca_pesan(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $message = ContactMessage::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'topic' => 'general',
            'message' => 'Pertanyaan umum tentang perlengkapan.',
            'is_read' => true,
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.messages.toggle-read', $message));

        $response->assertRedirect();
        $this->assertFalse($message->fresh()->is_read);
    }

    public function test_admin_dapat_menghapus_pesan(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $message = ContactMessage::create([
            'name' => 'Spam Sender',
            'email' => 'spam@example.com',
            'topic' => 'general',
            'message' => 'Pesan spam yang tidak diperlukan.',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.messages.destroy', $message));

        $response->assertRedirect();
        $this->assertDatabaseMissing('contact_messages', [
            'id' => $message->id,
        ]);
    }

    public function test_tamu_atau_bukan_admin_tidak_bisa_mengakses_kotak_pesan(): void
    {
        $response = $this->get(route('admin.messages.index'));
        $response->assertRedirect(route('login'));

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $responseCustomer = $this->actingAs($customer)->get(route('admin.messages.index'));
        $responseCustomer->assertForbidden();
    }
}
