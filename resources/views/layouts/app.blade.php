<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <title>@yield('title', config('app.name', 'VenYou'))</title>

        <link rel="icon" type="image/jpeg" href="{{ asset('images/venyou-logo.jpg') }}">
    </head>
    <body class="flex min-h-screen flex-col bg-canvas font-sans text-ink antialiased">
        @include('partials.navbar')

        <main class="flex-1">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
                @include('partials.alerts')
                @yield('content')
            </div>
        </main>

        <footer class="border-t border-line bg-surface py-6 text-center text-sm text-muted">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                &copy; {{ date('Y') }} {{ config('app.name', 'VenYou') }} &mdash; Venue For You. Platform Reservasi Venue Olahraga.
            </div>
        </footer>

        @stack('scripts')
    </body>
</html>
