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

            <div class="px-4 py-8 sm:px-6 sm:py-10 lg:px-12">
                @unless (View::hasSection('hide_alerts'))
                    @include('partials.alerts')
                @endunless
                @yield('content')
            </div>
        </main>

        @include('partials.footer')

        {{-- Asisten hanya di beranda supaya tidak menutupi tombol di halaman pemesanan --}}
        @if (auth()->check() && request()->is('/'))
            @include('partials.chatbot')
        @endif

        @stack('scripts')
    </body>
</html>
