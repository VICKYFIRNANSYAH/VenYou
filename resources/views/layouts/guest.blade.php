<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Autentikasi') - {{ config('app.name', 'VenYou') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        @stack('styles')
    </head>
    <body class="min-h-screen flex flex-col items-center justify-center bg-canvas px-4 py-8 text-ink font-sans antialiased">
        <div class="mb-6 text-center">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-2xl font-bold text-ink tracking-tight">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand text-brand-ink">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" />
                    </svg>
                </span>
                <span>{{ config('app.name', 'VenYou') }}</span>
            </a>
        </div>

        <div class="w-full max-w-md rounded-2xl bg-surface p-6 sm:p-8 shadow-soft border border-line">
            @include('partials.alerts')
            @yield('content')
        </div>

        @stack('scripts')
    </body>
</html>
