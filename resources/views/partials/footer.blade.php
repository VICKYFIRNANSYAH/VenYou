<footer class="bg-surface border-t border-line mt-16 pt-12 pb-8 text-sm text-muted">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 pb-10 border-b border-line">
            {{-- Brand & Deskripsi --}}
            <div class="lg:col-span-2 space-y-4">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand text-brand-ink shadow-soft">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" />
                        </svg>
                    </span>
                    <div class="leading-tight">
                        <span class="block text-xl font-bold text-ink tracking-tight">VenYou</span>
                        <span class="block text-xs font-medium text-muted">Book &amp; Play</span>
                    </div>
                </a>
                <p class="text-xs text-muted leading-relaxed max-w-sm">
                    Platform reservasi venue dan fasilitas olahraga terbaik. Temukan lapangan di sekitarmu, cek jadwal kosong secara real-time, dan booking tanpa antre.
                </p>
                <div class="pt-1 flex items-center gap-3 text-muted">
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-ink bg-canvas px-3 py-1.5 rounded-full border border-line">
                        <span class="h-2 w-2 rounded-full bg-status-completed animate-pulse"></span>
                        Sistem Online 24/7
                    </span>
                </div>
            </div>

            {{-- Kolom 1: Navigasi --}}
            <div>
                <p class="font-bold text-ink text-xs uppercase tracking-wider mb-4">Navigasi</p>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ url('/') }}" class="hover:text-brand transition-colors">Beranda</a></li>
                    <li><a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}" class="hover:text-brand transition-colors">Katalog Venue</a></li>
                    <li><a href="#cara-booking" class="hover:text-brand transition-colors">Cara Booking</a></li>
                    <li><a href="#gabung-mitra" class="hover:text-brand transition-colors">Daftar Jadi Mitra</a></li>
                </ul>
            </div>

            {{-- Kolom 2: Cabang Olahraga --}}
            <div>
                <p class="font-bold text-ink text-xs uppercase tracking-wider mb-4">Kategori Populer</p>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ Route::has('venues.index') ? route('venues.index', ['sport' => 'futsal']) : '#katalog' }}" class="hover:text-brand transition-colors">Sewa Lapangan Futsal</a></li>
                    <li><a href="{{ Route::has('venues.index') ? route('venues.index', ['sport' => 'badminton']) : '#katalog' }}" class="hover:text-brand transition-colors">Sewa Lapangan Badminton</a></li>
                    <li><a href="{{ Route::has('venues.index') ? route('venues.index', ['sport' => 'basket']) : '#katalog' }}" class="hover:text-brand transition-colors">Sewa Lapangan Basket</a></li>
                    <li><a href="{{ Route::has('venues.index') ? route('venues.index', ['sport' => 'mini-soccer']) : '#katalog' }}" class="hover:text-brand transition-colors">Sewa Mini Soccer</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Bantuan & Kontak --}}
            <div>
                <p class="font-bold text-ink text-xs uppercase tracking-wider mb-4">Bantuan</p>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="#" class="hover:text-brand transition-colors">Pusat Bantuan / FAQ</a></li>
                    <li><a href="#" class="hover:text-brand transition-colors">Syarat &amp; Ketentuan</a></li>
                    <li><a href="#" class="hover:text-brand transition-colors">Kebijakan Privasi</a></li>
                    <li><a href="https://wa.me/" target="_blank" class="hover:text-brand transition-colors font-semibold text-emerald-600">WhatsApp Customer Care</a></li>
                </ul>
            </div>
        </div>

        {{-- Bottom Copyright & Social --}}
        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <p>&copy; {{ date('Y') }} <strong>VenYou</strong>. Hak cipta dilindungi undang-undang.</p>
            <div class="flex items-center gap-4 text-muted">
                <span>Dibuat untuk komunitas pecinta olahraga di Indonesia.</span>
            </div>
        </div>
    </div>
</footer>
