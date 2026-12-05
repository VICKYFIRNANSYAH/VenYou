<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    private function configure(bool $on = true): void
    {
        config([
            'services.google.client_id' => $on ? 'test-client-id' : null,
            'services.google.client_secret' => $on ? 'test-secret' : null,
        ]);
    }

    private function fakeGoogleUser(string $email = 'budi@gmail.com', string $id = 'g-123', bool $verified = true, string $name = 'Budi Santoso'): void
    {
        $user = (new SocialiteUser)->map(['id' => $id, 'name' => $name, 'email' => $email, 'avatar' => 'https://lh3.googleusercontent.com/a/foto']);
        $user->user = ['sub' => $id, 'email' => $email, 'email_verified' => $verified];

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andReturn($user);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    public function test_buttons_are_hidden_until_google_is_configured(): void
    {
        $this->configure(false);
        $this->get(route('login'))->assertOk()->assertDontSee('Masuk dengan Google');
        $this->get(route('auth.google'))->assertNotFound();
        $this->get(route('auth.google.callback'))->assertNotFound();

        $this->configure();
        $this->get(route('login'))->assertOk()->assertSee('Masuk dengan Google');
        $this->get(route('register'))->assertOk()->assertSee('Daftar dengan Google');
    }

    public function test_redirect_goes_to_google_with_required_scopes(): void
    {
        $this->configure();

        $response = $this->get(route('auth.google'));

        $response->assertRedirectContains('accounts.google.com');
        $this->assertStringContainsString('client_id=test-client-id', $response->headers->get('Location'));
        $this->assertStringContainsString('email', $response->headers->get('Location'));
    }

    public function test_new_google_user_is_registered_as_verified_customer_and_logged_in(): void
    {
        $this->configure();
        $this->fakeGoogleUser();

        $this->get(route('auth.google.callback'))->assertRedirect(route('profile.edit'));

        $user = User::where('email', 'budi@gmail.com')->firstOrFail();
        $this->assertSame('g-123', $user->google_id);
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertNotNull($user->email_verified_at);
        $this->assertStringStartsWith('https://', $user->avatar);
        $this->assertAuthenticatedAs($user);
    }

    public function test_returning_google_user_is_logged_in_without_duplicates(): void
    {
        $this->configure();
        $existing = User::factory()->create(['email' => 'budi@gmail.com', 'google_id' => 'g-123']);
        $this->fakeGoogleUser(email: 'ganti-email@gmail.com');

        $this->get(route('auth.google.callback'));

        $this->assertAuthenticatedAs($existing);
        $this->assertSame(1, User::count());
    }

    public function test_existing_verified_account_is_linked_by_email(): void
    {
        $this->configure();
        $user = User::factory()->create(['email' => 'budi@gmail.com', 'email_verified_at' => now()]);
        $oldHash = $user->password;
        $this->fakeGoogleUser(email: 'Budi@Gmail.com');

        $this->get(route('auth.google.callback'));

        $this->assertSame('g-123', $user->fresh()->google_id);
        $this->assertSame($oldHash, $user->fresh()->password);
        $this->assertAuthenticatedAs($user);
        $this->assertSame(1, User::count());
    }

    public function test_linking_an_unverified_local_account_revokes_its_old_password(): void
    {
        $this->configure();
        $user = User::factory()->create(['email' => 'budi@gmail.com', 'email_verified_at' => null, 'password' => 'SandiPenyerang1!']);
        $this->fakeGoogleUser();

        $this->get(route('auth.google.callback'));

        $fresh = $user->fresh();
        $this->assertFalse(Hash::check('SandiPenyerang1!', $fresh->password));
        $this->assertNotNull($fresh->email_verified_at);
        $this->assertSame('g-123', $fresh->google_id);
    }

    public function test_unverified_google_email_is_rejected(): void
    {
        $this->configure();
        $this->fakeGoogleUser(verified: false);

        $this->get(route('auth.google.callback'))->assertRedirect(route('login'))->assertSessionHasErrors('login');

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_inactive_account_cannot_sign_in_with_google(): void
    {
        $this->configure();
        User::factory()->create(['email' => 'budi@gmail.com', 'google_id' => 'g-123', 'status' => User::STATUS_INACTIVE]);
        $this->fakeGoogleUser();

        $this->get(route('auth.google.callback'))->assertRedirect(route('login'))->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_admin_goes_to_admin_dashboard(): void
    {
        $this->configure();
        User::factory()->create(['email' => 'budi@gmail.com', 'google_id' => 'g-123', 'role' => User::ROLE_ADMIN]);
        $this->fakeGoogleUser();

        $this->get(route('auth.google.callback'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_cancelled_consent_and_provider_errors_return_to_login(): void
    {
        $this->configure();

        $this->get(route('auth.google.callback', ['error' => 'access_denied']))
            ->assertRedirect(route('login'))->assertSessionHasErrors('login');

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andThrow(new \RuntimeException('invalid state'));
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $this->get(route('auth.google.callback'))->assertRedirect(route('login'))->assertSessionHasErrors('login');
        $this->assertGuest();
    }
}
