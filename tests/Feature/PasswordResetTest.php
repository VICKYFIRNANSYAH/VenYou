<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_links_to_forgot_password_and_form_renders(): void
    {
        $this->get(route('login'))->assertOk()->assertSee(route('password.request'), false)->assertSee('Lupa kata sandi?');
        $this->get(route('password.request'))->assertOk()->assertSee('Kirim Tautan Atur Ulang');
    }

    public function test_reset_link_is_sent_to_registered_email(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'andi@example.test']);

        $this->post(route('password.email'), ['email' => 'andi@example.test'])
            ->assertRedirect()
            ->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_unknown_email_gets_same_response_and_no_email(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'tidak-ada@example.test'])
            ->assertRedirect()
            ->assertSessionHas('success');

        Notification::assertNothingSent();
    }

    public function test_inactive_account_does_not_receive_reset_link(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'nonaktif@example.test', 'status' => User::STATUS_INACTIVE]);

        $this->post(route('password.email'), ['email' => 'nonaktif@example.test'])->assertSessionHas('success');

        Notification::assertNothingSent();
    }

    public function test_email_must_be_valid(): void
    {
        $this->post(route('password.email'), ['email' => 'bukan-email'])->assertSessionHasErrors('email');
        $this->post(route('password.email'), [])->assertSessionHasErrors('email');
    }

    public function test_reset_mail_is_in_indonesian_and_points_to_reset_page(): void
    {
        $user = User::factory()->create(['name' => 'Andi', 'email' => 'andi@example.test']);
        $mail = (new ResetPasswordNotification('token-rahasia'))->toMail($user);

        $this->assertSame('Atur ulang kata sandi akun VenYou', $mail->subject);
        $html = (string) $mail->render();
        $this->assertStringContainsString('Atur Ulang Kata Sandi', $html);
        $this->assertStringContainsString('/reset-password/token-rahasia', $html);
        $this->assertStringContainsString(rawurlencode('andi@example.test'), $html);
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        $user = User::factory()->create(['email' => 'andi@example.test', 'password' => 'password-lama']);
        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk()->assertSee('Buat Kata Sandi Baru');

        $this->post(route('password.update'), [
            'token' => $token, 'email' => $user->email,
            'password' => 'password-baru-123', 'password_confirmation' => 'password-baru-123',
        ])->assertRedirect(route('login'))->assertSessionHas('success');

        $this->assertTrue(Hash::check('password-baru-123', $user->fresh()->password));
        $this->assertFalse(Hash::check('password-lama', $user->fresh()->password));

        // Token hanya sekali pakai.
        $this->post(route('password.update'), [
            'token' => $token, 'email' => $user->email,
            'password' => 'password-lain-456', 'password_confirmation' => 'password-lain-456',
        ])->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('password-baru-123', $user->fresh()->password));
    }

    public function test_invalid_token_is_rejected_and_password_unchanged(): void
    {
        $user = User::factory()->create(['email' => 'andi@example.test', 'password' => 'password-lama']);

        $this->post(route('password.update'), [
            'token' => 'token-palsu', 'email' => $user->email,
            'password' => 'password-baru-123', 'password_confirmation' => 'password-baru-123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));
    }

    public function test_new_password_must_be_confirmed_and_long_enough(): void
    {
        $user = User::factory()->create(['email' => 'andi@example.test']);
        $token = Password::createToken($user);

        $this->post(route('password.update'), ['token' => $token, 'email' => $user->email, 'password' => 'pendek', 'password_confirmation' => 'pendek'])
            ->assertSessionHasErrors('password');
        $this->post(route('password.update'), ['token' => $token, 'email' => $user->email, 'password' => 'panjang-sekali-1', 'password_confirmation' => 'beda-sekali-2'])
            ->assertSessionHasErrors('password');
    }

    public function test_user_can_login_with_new_password_after_reset(): void
    {
        $user = User::factory()->create(['email' => 'andi@example.test', 'password' => 'password-lama']);
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token, 'email' => $user->email,
            'password' => 'password-baru-123', 'password_confirmation' => 'password-baru-123',
        ]);

        $this->post(route('login.store'), ['login' => $user->email, 'password' => 'password-baru-123'])->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }
}
