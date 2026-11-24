<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <title>@yield('title', 'Admin') - {{ config('app.name', 'VenYou') }}</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/venyou-logo.jpg') }}">
        @stack('styles')
    </head>
    <body class="min-h-screen bg-canvas font-sans text-ink antialiased">
        <a href="#main" class="sr-only z-50 rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-brand-ink focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
            Lewati ke konten
        </a>

        <div id="sidebar-overlay" data-sidebar-close class="fixed inset-0 z-30 hidden bg-ink/40 backdrop-blur-sm animate-fade-in lg:hidden"></div>

        @include('admin.partials.sidebar')

        <div class="admin-main flex min-h-screen min-w-0 flex-col">
            @include('admin.partials.topbar')

            <main id="main" class="mx-auto w-full max-w-[1400px] flex-1 px-4 py-6 sm:px-6 lg:py-8">
                @include('partials.alerts')
                @yield('content')
            </main>

            <footer class="border-t border-line px-4 py-4 text-center text-xs text-muted sm:px-6">
                &copy; {{ date('Y') }} {{ config('app.name', 'VenYou') }} &middot; Venue For You
            </footer>
        </div>

        <script>
            document.addEventListener('click', (e) => {
                if (e.target.tagName === 'DIALOG' && e.target.open) {
                    const rect = e.target.getBoundingClientRect();
                    const isInDialog = (rect.top <= e.clientY && e.clientY <= rect.top + rect.height &&
                                        rect.left <= e.clientX && e.clientX <= rect.left + rect.width);
                    if (!isInDialog) {
                        e.target.close();
                    }
                }
            });
        </script>
        @stack('scripts')
    </body>
</html>
