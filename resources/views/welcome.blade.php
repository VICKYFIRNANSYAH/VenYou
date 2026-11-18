<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'VenYou') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-gray-50 text-gray-900 antialiased">
        <main class="min-h-screen flex items-center justify-center p-6">
            <div class="max-w-lg text-center space-y-3">
                <h1 class="text-3xl font-bold tracking-tight">VenYou</h1>
                <p class="text-gray-600">
                    Platform reservasi venue berbasis Laravel &amp; Blade.
                </p>
            </div>
        </main>
    </body>
</html>
