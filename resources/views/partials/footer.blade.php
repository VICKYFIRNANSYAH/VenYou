<footer class="bg-surface border-t border-line mt-16 pt-12 pb-8 text-sm text-muted">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-line">
            {{-- Brand & Deskripsi --}}
            <div class="lg:col-span-2 space-y-4">
                <a href="{{ url('/') }}" class="inline-flex">
                    <x-brand-logo size="h-10 w-10" sub="Venue For You" />
                </a>
                <p class="text-xs text-muted leading-relaxed max-w-sm">
                    Platform reservasi venue dan fasilitas olahraga terbaik. Temukan lapangan di sekitarmu, cek jadwal kosong secara real-time, dan booking secara instan.
                </p>
            </div>

            {{-- Kolom 1: Navigasi --}}
            <div>
                <p class="font-bold text-ink text-xs uppercase tracking-wider mb-4">Navigasi</p>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ url('/') }}" class="hover:text-brand transition-colors">Beranda</a></li>
                    <li><a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}" class="hover:text-brand transition-colors">Venue</a></li>
                    <li><a href="{{ Route::has('faq.index') ? route('faq.index') : url('/faq') }}" class="hover:text-brand transition-colors">FAQ</a></li>
                    <li><a href="{{ Route::has('contact.index') ? route('contact.index') : url('/kontak') }}" class="hover:text-brand transition-colors">Kontak</a></li>
                </ul>
            </div>

            {{-- Kolom 2: Bantuan & Kontak --}}
            <div>
                <p class="font-bold text-ink text-xs uppercase tracking-wider mb-4">Bantuan</p>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ Route::has('faq.index') ? route('faq.index') : url('/faq') }}" class="hover:text-brand transition-colors">Pusat Bantuan / FAQ</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-brand transition-colors">Syarat &amp; Ketentuan</a></li>
                    <li><a href="#" class="hover:text-brand transition-colors">Kebijakan Privasi</a></li>
                    <li><a href="{{ config('venyou.whatsapp_url', 'https://wa.me/6285936577552') }}" target="_blank" class="hover:text-brand transition-colors font-semibold text-emerald-700 dark:text-emerald-400">WhatsApp ({{ config('venyou.whatsapp_display', '+62 859-3657-7552') }})</a></li>
                </ul>
            </div>
        </div>

        {{-- Bottom Copyright --}}
        <div class="pt-6 text-center sm:text-left text-xs">
            <p>&copy; {{ date('Y') }} <strong>VenYou</strong>. Hak cipta dilindungi undang-undang.</p>
        </div>
    </div>
</footer>
