<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <title>@yield('title', 'Autentikasi') - {{ config('app.name', 'VenYou') }}</title>

        <link rel="icon" type="image/jpeg" href="{{ asset('images/venyou-logo.jpg') }}">
    </head>
    <body class="flex min-h-screen flex-col items-center justify-center bg-canvas px-4 py-8 font-sans text-ink antialiased">
        <div class="absolute right-4 top-4">
            <x-theme-toggle />
        </div>

        <div class="mb-6 text-center animate-fade-up">
            <a href="{{ url('/') }}" class="inline-flex">
                <x-brand-logo size="h-10 w-10" />
            </a>
        </div>

        <div class="card w-full max-w-md animate-fade-up p-6 sm:p-8" style="animation-delay: 60ms">
            @include('partials.alerts')
            @yield('content')
        </div>

        @stack('scripts')
    </body>
</html>
