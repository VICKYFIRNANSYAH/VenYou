<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <title>@yield('title', config('app.name', 'VenYou'))</title>
    </head>
    <body class="flex min-h-screen flex-col bg-canvas font-sans text-ink antialiased">
        @include('partials.navbar')

        <main class="flex-1">
            {{-- Slot opsional di luar kontainer: untuk hero full-bleed (lihat welcome.blade.php) --}}
            @yield('hero')

            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
                @unless (View::hasSection('hide_alerts'))
                    @include('partials.alerts')
                @endunless
                @yield('content')
            </div>
        </main>

        @include('partials.footer')

        @auth
            @include('partials.chatbot')
        @endauth

        @stack('scripts')
    </body>
</html>
