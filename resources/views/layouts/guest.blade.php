<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        @include('partials.head')
        <title>@yield('title', 'Autentikasi') - {{ config('app.name', 'VenYou') }}</title>

        <link rel="icon" type="image/png" href="{{ asset('images/venyou-mark.png') }}">
    </head>
    <body class="min-h-screen bg-canvas font-sans text-ink antialiased lg:h-screen lg:overflow-hidden">
        {{-- Floating Toast Pop-up Notification --}}
        @if (session('success') || session('status') || session('error') || session('warning'))
            <div id="toast-notification"
                 class="fixed right-4 top-4 z-50 flex w-full max-w-sm animate-fade-down items-start gap-3 rounded-xl border border-line bg-surface/95 p-4 shadow-float backdrop-blur-md"
                 role="alert"
                 aria-live="polite">
                <div class="mt-0.5 shrink-0">
                    @if (session('success') || session('status'))
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-success/15 text-success">
                            <x-icon name="check-circle" class="h-4 w-4" />
                        </span>
                    @else
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-danger/15 text-danger">
                            <x-icon name="alert" class="h-4 w-4" />
                        </span>
                    @endif
                </div>

                <div class="flex-1 text-xs font-medium leading-snug text-ink sm:text-sm">
                    {{ session('success') ?? session('status') ?? session('error') ?? session('warning') }}
                </div>

                <button type="button"
                        onclick="document.getElementById('toast-notification')?.remove()"
                        class="cursor-pointer text-muted transition-colors hover:text-ink shrink-0 p-0.5"
                        aria-label="Tutup notifikasi">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>

            <script>
                setTimeout(function () {
                    var toast = document.getElementById('toast-notification');
                    if (toast) {
                        toast.style.transition = 'all 0.35s ease-out';
                        toast.style.opacity = '0';
                        toast.style.transform = 'translateY(-10px)';
                        setTimeout(function () { toast.remove(); }, 350);
                    }
                }, 4000);
            </script>
        @endif

        <div class="flex min-h-screen lg:h-screen">
            {{-- Panel kiri: sengaja hanya logo dan slogan --}}
            <aside class="relative hidden w-5/12 flex-col items-center justify-center overflow-hidden bg-linear-to-br from-brand-950 via-brand-900 to-brand-800 p-8 text-white lg:flex xl:p-12">
                {{-- Ambient glow dekoratif --}}
                <div class="pointer-events-none absolute -left-20 -top-20 h-96 w-96 rounded-full bg-brand-500/25 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-20 -right-20 h-96 w-96 rounded-full bg-brand-400/20 blur-3xl"></div>

                {{-- Logo, Nama Brand "VenYou", dan Slogan "VENUE FOR YOU" --}}
                <div class="relative z-10 text-center">
                    <a href="{{ url('/') }}" class="inline-block transition-transform duration-fast hover:scale-105" title="Kembali ke Beranda">
                        <img src="{{ asset('images/venyou-mark.png') }}"
                             alt="VenYou Logo"
                             width="128"
                             height="128"
                             class="mx-auto h-24 w-24 rounded-3xl object-contain shadow-2xl ring-1 ring-white/20 xl:h-28 xl:w-28">
                    </a>

                    <div class="mt-5">
                        <span class="block font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                            Ven<span class="text-brand-accent">You</span>
                        </span>
                        <h1 class="mt-2 font-display text-xs font-bold uppercase tracking-widest text-brand-accent/80 sm:text-sm">
                            VENUE FOR YOU
                        </h1>
                    </div>
                </div>
            </aside>

            {{-- Panel Kanan: Form Konten --}}
            <main class="flex min-w-0 flex-1 flex-col justify-between overflow-x-hidden overflow-y-auto px-4 py-4 sm:px-8 sm:py-6 lg:px-8 lg:py-5">
                {{-- Top Navigation: Back button & Theme toggle --}}
                <div class="flex items-center justify-between shrink-0">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-ink transition-colors">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Kembali ke Beranda</span>
                    </a>
                    <x-theme-toggle />
                </div>

                {{-- Form Center Wrapper --}}
                <div class="mx-auto my-auto w-full py-2 @yield('wrapper-width', 'max-w-md')">
                    {{-- Mobile logo branding (tampil saat layar kecil) --}}
                    <div class="mb-4 flex justify-center lg:hidden">
                        <a href="{{ url('/') }}" class="inline-flex">
                            <x-brand-logo size="h-9 w-9" sub="Venue For You" />
                        </a>
                    </div>

                    <div class="card p-6 shadow-soft animate-fade-up sm:p-8 short:p-5">
                        @yield('content')
                    </div>
                </div>

                {{-- Bottom Mobile Copyright --}}
                <div class="shrink-0 py-2 text-center text-xs text-muted lg:hidden">
                    &copy; {{ date('Y') }} VenYou. All rights reserved.
                </div>
            </main>
        </div>

        @stack('scripts')
    </body>
</html>
