{{--
    <head> bersama untuk SEMUA layout (app, admin, guest).
    Font, tema, dan aset Vite hanya diatur di sini agar seragam bagi seluruh anggota tim.
    Jangan menambahkan <link> font atau skrip tema di layout lain.
--}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="@yield('meta_description', 'VenYou - Platform reservasi lapangan olahraga instan dan terpercaya. Temukan lapangan futsal, badminton, basket, dan mini soccer terbaik dengan harga transparan.')">
<meta name="theme-color" content="#1D63ED">
<link rel="icon" type="image/png" href="{{ asset('images/venyou-mark.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/venyou-mark.png') }}">
<link rel="canonical" href="{{ rtrim(config('venyou.canonical_url'), '/').'/'.ltrim(request()->path(), '/') }}">

@stack('preload')

{{-- Terapkan tema & status sidebar sebelum render pertama (mencegah layar berkedip) --}}
<script>
    (function () {
        try {
            var pref = localStorage.getItem('venyou-theme') || 'system';
            var dark = pref === 'dark' || (pref === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-sidebar', localStorage.getItem('venyou-sidebar') || 'expanded');
        } catch (e) {
            document.documentElement.setAttribute('data-theme', 'light');
        }
    })();
</script>

@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    {{-- Font utama (huruf latin) dimuat lebih awal agar teks tidak berganti font dan menghitung ulang tata letak. --}}
    @if (! file_exists(public_path('hot')))
        <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource-variable/plus-jakarta-sans/files/plus-jakarta-sans-latin-wght-normal.woff2') }}">
        <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource-variable/outfit/files/outfit-latin-wght-normal.woff2') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@endif

@stack('styles')
