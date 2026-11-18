<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        // Log Viewer (/admin/log-viewer) khusus developer.
        // TODO: ganti dengan pengecekan permission/role setelah modul Auth & Role selesai.
        Gate::define('viewLogViewer', fn ($user = null) => $this->app->environment('local'));
    }
}
