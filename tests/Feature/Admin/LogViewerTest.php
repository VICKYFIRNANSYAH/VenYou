<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogViewerTest extends TestCase
{
    use RefreshDatabase;

    public function test_log_viewer_is_developer_only(): void
    {
        // Lingkungan testing/produksi: ditolak sampai permission dibuat.
        $this->get('/admin/log-viewer')->assertForbidden();

        // Lingkungan lokal: boleh dibuka lewat URL.
        $this->app['env'] = 'local';
        $this->get('/admin/log-viewer')->assertOk();
    }

    public function test_log_viewer_is_not_listed_in_sidebar(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertDontSee('log-viewer');
    }

    public function test_admin_can_access_log_viewer(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin)->get('/admin/log-viewer')->assertOk();
    }

    public function test_customer_cannot_access_log_viewer(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $this->actingAs($customer)->get('/admin/log-viewer')->assertForbidden();
    }
}
