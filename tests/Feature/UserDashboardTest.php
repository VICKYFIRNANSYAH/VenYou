<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_user_dashboard_redirects_authenticated_user_to_unified_profile(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route('profile.edit'));
    }

    public function test_user_profile_displays_authenticated_user_info_and_tabs(): void
    {
        $user = User::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertStatus(200);
        $response->assertSee('Andi Pratama');
        $response->assertSee('andi@example.com');
        $response->assertSee('Profil &amp; Keamanan', false);
        $response->assertSee('Riwayat Booking');
    }

    public function test_user_profile_renders_booking_history_tab(): void
    {
        $user = User::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('profile.edit', ['tab' => 'pesanan']));

        $response->assertStatus(200);
        $response->assertSee('Total Booking');
        $response->assertSee('Jadwal Mendatang');
        $response->assertSee('Belum ada riwayat booking');
    }

    public function test_user_can_update_profile_info_without_changing_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Budi Baru',
            'email' => 'budi.baru@example.com',
            'phone' => '087546328999',
            'current_password' => '',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('profile.edit', ['tab' => 'profil']));
        $response->assertSessionHas('success', 'Profil berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Budi Baru', $user->name);
        $this->assertSame('budi.baru@example.com', $user->email);
        $this->assertSame('087546328999', $user->phone);
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_user_can_update_password_with_valid_current_password(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('oldpassword123'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'current_password' => 'oldpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('profile.edit', ['tab' => 'profil']));

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_user_can_remove_avatar_photo(): void
    {
        $user = User::factory()->create([
            'avatar' => 'avatars/dummy.jpg',
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'remove_avatar' => '1',
        ]);

        $response->assertRedirect(route('profile.edit', ['tab' => 'profil']));

        $user->refresh();
        $this->assertNull($user->avatar);
    }
}
