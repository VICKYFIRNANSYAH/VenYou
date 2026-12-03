<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\Role;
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

    public function test_staf_tanpa_izin_message_list_tidak_bisa_mengakses_pesan(): void
    {
        Role::updateOrCreate(['slug' => 'operator'], ['name' => 'Operator', 'permissions' => ['booking-checkin'], 'is_system' => false]);
        $staff = User::factory()->create(['role' => 'operator', 'status' => 'active']);

        $response = $this->actingAs($staff)->get(route('admin.messages.index'));
        $response->assertForbidden();
    }

    public function test_staf_dengan_izin_message_list_bisa_mengakses_dan_melihat_detail(): void
    {
        Role::create(['name' => 'Helpdesk', 'slug' => 'helpdesk', 'permissions' => ['message-list'], 'is_system' => false]);
        $staff = User::factory()->create(['role' => 'helpdesk', 'status' => 'active']);

        $message = ContactMessage::create([
            'name' => 'Rina Wijaya',
            'email' => 'rina@example.com',
            'topic' => 'booking',
            'message' => 'Pertanyaan jadwal lapangan badminton.',
        ]);

        $responseIndex = $this->actingAs($staff)->get(route('admin.messages.index'));
        $responseIndex->assertOk()->assertSee('Rina Wijaya');

        $responseShow = $this->actingAs($staff)->get(route('admin.messages.show', $message));
        $responseShow->assertOk()->assertJson(['name' => 'Rina Wijaya']);

        // Staf helpdesk tanpa izin message-delete dilarang menghapus
        $responseDelete = $this->actingAs($staff)->delete(route('admin.messages.destroy', $message));
        $responseDelete->assertForbidden();
        $this->assertDatabaseHas('contact_messages', ['id' => $message->id]);
    }

    public function test_admin_dapat_melakukan_bulk_action_pada_pesan(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $m1 = ContactMessage::create(['name' => 'User 1', 'email' => 'u1@example.com', 'topic' => 'general', 'message' => 'Pesan 1', 'is_read' => false]);
        $m2 = ContactMessage::create(['name' => 'User 2', 'email' => 'u2@example.com', 'topic' => 'booking', 'message' => 'Pesan 2', 'is_read' => false]);

        // Bulk tandai dibaca
        $this->actingAs($admin)->post(route('admin.messages.bulk'), [
            'ids' => [$m1->id, $m2->id],
            'action' => 'mark_read',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertTrue($m1->fresh()->is_read);
        $this->assertTrue($m2->fresh()->is_read);

        // Bulk tandai belum dibaca
        $this->actingAs($admin)->post(route('admin.messages.bulk'), [
            'ids' => [$m1->id],
            'action' => 'mark_unread',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertFalse($m1->fresh()->is_read);

        // Bulk hapus
        $this->actingAs($admin)->post(route('admin.messages.bulk'), [
            'ids' => [$m1->id, $m2->id],
            'action' => 'delete',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseMissing('contact_messages', ['id' => $m1->id]);
        $this->assertDatabaseMissing('contact_messages', ['id' => $m2->id]);
    }
}
