<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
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

        // Antarmuka berbahasa Indonesia: nama bulan dan waktu relatif tidak bergantung pada APP_LOCALE server.
        Carbon::setLocale('id');

        // Log Viewer (/admin/log-viewer): diizinkan jika lingkungan lokal ATAU user adalah admin
        Gate::define('viewLogViewer', function ($user = null) {
            if ($user) {
                return $user->role === 'admin';
            }

            return $this->app->environment('local');
        });
    }
}
