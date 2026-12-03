<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DefaultUsersSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DefaultUsersSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_one_admin_and_one_customer(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@venyou.id')->firstOrFail();
        $customer = User::where('email', 'customer@venyou.id')->firstOrFail();

        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertSame(User::ROLE_CUSTOMER, $customer->role);
        $this->assertTrue($admin->canAccessAdmin());
        $this->assertFalse($customer->canAccessAdmin());
        $this->assertTrue(Hash::check(config('venyou.seed_password'), $admin->password));
        $this->assertSame(2, User::count());
    }

    public function test_default_accounts_can_log_in(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post(route('login.store'), ['email' => 'admin@venyou.id', 'password' => config('venyou.seed_password')])
            ->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs(User::where('email', 'admin@venyou.id')->first());
    }

    public function test_reseeding_is_idempotent_and_keeps_changed_passwords(): void
    {
        $this->seed(DefaultUsersSeeder::class);
        User::where('email', 'admin@venyou.id')->first()->update(['password' => 'SandiBaru123!']);

        $this->seed(DefaultUsersSeeder::class);

        $this->assertSame(2, User::count());
        $this->assertTrue(Hash::check('SandiBaru123!', User::where('email', 'admin@venyou.id')->first()->password));
    }

    public function test_seeder_is_skipped_in_production(): void
    {
        $this->app['env'] = 'production';

        (new DefaultUsersSeeder)->run();

        $this->assertSame(0, User::count());
    }

    public function test_users_role_must_reference_an_existing_role(): void
    {
        $this->assertTrue(Role::where('slug', 'admin')->exists());
        $this->assertTrue(Role::where('slug', 'customer')->exists());

        $this->expectException(QueryException::class);
        User::factory()->create(['role' => 'peran-tidak-ada']);
    }

    public function test_role_in_use_cannot_be_deleted_at_database_level(): void
    {
        User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->expectException(QueryException::class);
        Role::where('slug', 'customer')->delete();
    }
}
