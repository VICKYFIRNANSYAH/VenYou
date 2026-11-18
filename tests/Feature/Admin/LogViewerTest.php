<?php

namespace Tests\Feature\Admin;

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
        $this->get(route('admin.dashboard'))->assertDontSee('log-viewer');
    }
}
