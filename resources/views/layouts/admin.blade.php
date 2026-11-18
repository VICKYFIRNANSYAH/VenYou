<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Admin Panel') - {{ config('app.name', 'VenYou') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        @stack('styles')
    </head>
    <body class="theme-dark min-h-screen bg-canvas text-ink font-sans antialiased">
        <div class="min-h-screen flex">
            @include('partials.admin-sidebar')

            <div class="flex-1 flex flex-col min-w-0">
                <header class="h-16 bg-surface border-b border-line px-4 sm:px-6 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button type="button" id="open-sidebar"
                                class="lg:hidden rounded-lg border border-line bg-raised px-2.5 py-1.5 text-sm text-ink hover:border-muted transition-colors">
                            Menu
                        </button>
                        <h1 class="text-base sm:text-lg font-semibold text-ink">
                            @yield('page-title', 'Dashboard Admin')
                        </h1>
                    </div>

                    <div class="flex items-center gap-3 text-sm">
                        @auth
                            <span class="text-muted">{{ auth()->user()->name }}</span>
                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="rounded-full border border-line bg-raised px-4 py-1.5 text-ink hover:border-muted transition-colors">
                                        Keluar
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </header>

                <main class="flex-1 p-4 sm:p-6">
                    @include('partials.alerts')
                    @yield('content')
                </main>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const sidebar = document.getElementById('admin-sidebar');
                const openBtn = document.getElementById('open-sidebar');
                const closeBtn = document.getElementById('close-sidebar');

                openBtn?.addEventListener('click', () => sidebar?.classList.remove('-translate-x-full'));
                closeBtn?.addEventListener('click', () => sidebar?.classList.add('-translate-x-full'));
            });
        </script>

        @stack('scripts')
    </body>
</html>
