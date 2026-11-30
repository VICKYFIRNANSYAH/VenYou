@extends('layouts.app')

@section('title', 'Tanya Jawab (FAQ) - ' . config('app.name', 'VenYou'))

@section('content')
<div class="mx-auto max-w-4xl py-6 sm:py-10">
    {{-- Header --}}
    <div class="text-center max-w-2xl mx-auto space-y-3 pb-8 sm:pb-10 border-b border-line reveal-on-scroll">
        <h1 class="font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
            Pertanyaan yang Sering Diajukan
        </h1>
        <p class="text-sm text-muted leading-relaxed">
            Temukan jawaban lengkap seputar cara pemesanan, metode pembayaran, sistem anti-bentrok, hingga ketentuan main di lapangan mitra VenYou.
        </p>

        {{-- Kotak Pencarian FAQ Cepat --}}
        <div class="pt-3 max-w-lg mx-auto">
            <div class="relative flex items-center">
                <x-icon name="search" class="absolute left-4 h-4 w-4 text-muted pointer-events-none" />
                <input type="search"
                       id="faq-search"
                       placeholder="Cari pertanyaan (misal: refund, bayar, hujan, e-tiket)..."
                       autocomplete="off"
                       aria-label="Cari pertanyaan FAQ"
                       class="w-full rounded-full border border-line bg-surface py-2.5 pl-11 pr-10 text-xs sm:text-sm text-ink placeholder:text-subtle shadow-xs transition-all duration-200 focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/30">
                <button type="button"
                        id="faq-search-clear"
                        class="hidden absolute right-3 h-6 w-6 items-center justify-center rounded-full text-muted hover:bg-canvas hover:text-ink text-sm transition-colors"
                        aria-label="Hapus kata kunci pencarian">
                    &times;
                </button>
            </div>
            <p id="faq-search-counter" class="hidden mt-2 text-xs font-semibold text-brand text-left px-2"></p>
        </div>
    </div>

    {{-- Bar Filter Kategori & Tombol Aksi Buka/Tutup Semua --}}
    <div class="mt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 reveal-on-scroll">
        {{-- Kategori Pills --}}
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs" id="faq-category-filters" role="tablist" aria-label="Filter Kategori FAQ">
            <button type="button" data-cat="all" class="faq-filter-btn shrink-0 rounded-full px-3.5 py-1.5 font-bold transition-all bg-brand text-brand-ink shadow-xs">
                Semua Topik
            </button>
            <button type="button" data-cat="booking" class="faq-filter-btn shrink-0 rounded-full border border-line bg-surface px-3.5 py-1.5 font-semibold text-muted hover:border-brand/40 hover:text-ink transition-all">
                Pemesanan &amp; Slot
            </button>
            <button type="button" data-cat="payment" class="faq-filter-btn shrink-0 rounded-full border border-line bg-surface px-3.5 py-1.5 font-semibold text-muted hover:border-brand/40 hover:text-ink transition-all">
                Pembayaran &amp; Tiket
            </button>
            <button type="button" data-cat="rules" class="faq-filter-btn shrink-0 rounded-full border border-line bg-surface px-3.5 py-1.5 font-semibold text-muted hover:border-brand/40 hover:text-ink transition-all">
                Aturan &amp; Reschedule
            </button>
            <button type="button" data-cat="partner" class="faq-filter-btn shrink-0 rounded-full border border-line bg-surface px-3.5 py-1.5 font-semibold text-muted hover:border-brand/40 hover:text-ink transition-all">
                Kemitraan
            </button>
        </div>

        {{-- Tombol Buka/Tutup Semua --}}
        <div class="flex items-center gap-2 shrink-0 text-xs">
            <button type="button" id="faq-expand-all" class="rounded-lg border border-line bg-surface px-3 py-1 font-semibold text-muted hover:border-brand/40 hover:text-ink transition-all">
                Buka Semua
            </button>
            <button type="button" id="faq-collapse-all" class="rounded-lg border border-line bg-surface px-3 py-1 font-semibold text-muted hover:border-brand/40 hover:text-ink transition-all">
                Tutup Semua
            </button>
        </div>
    </div>

    {{-- State Kosong Jika Pencarian Tidak Ditemukan --}}
    <div id="faq-empty-state" class="hidden mt-10 rounded-2xl border border-line bg-surface p-8 text-center space-y-3 shadow-soft">
        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-soft text-brand mx-auto">
            <x-icon name="search" class="h-6 w-6" />
        </div>
        <h3 class="text-base font-bold text-ink">Pertanyaan Tidak Ditemukan</h3>
        <p class="text-xs sm:text-sm text-muted max-w-md mx-auto">
            Tidak ada pertanyaan atau jawaban yang cocok dengan kata kunci pencarian Anda. Coba gunakan kata kunci umum lain atau tanyakan langsung pada tim kami.
        </p>
        <button type="button" id="faq-empty-reset" class="btn btn-secondary text-xs rounded-full px-5 py-2">
            Reset Pencarian
        </button>
    </div>

    {{-- Daftar FAQ per Kategori --}}
    <div class="mt-8 space-y-10" id="faq-list-container">
        {{-- Kategori 1: Pemesanan & Ketersediaan Slot --}}
        <section class="faq-category-section space-y-4 reveal-on-scroll" data-category="booking">
            <div class="flex items-center gap-2.5 pb-2 border-b border-line">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand font-bold text-sm">
                    <x-icon name="calendar" class="h-4 w-4" />
                </span>
                <h2 class="text-lg font-bold font-display text-ink">
                    Pemesanan &amp; Ketersediaan Slot
                </h2>
            </div>

            <div class="space-y-3">
                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Apakah saya harus membuat akun terlebih dahulu untuk memesan lapangan?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        <strong>Tidak wajib.</strong> Anda dapat memesan lapangan sebagai tamu (<em>guest checkout</em>) tanpa perlu mendaftar akun terlebih dahulu. Cukup masukkan nama, email, dan nomor WhatsApp aktif untuk menerima kode booking dan e-tiket Anda. Namun jika memiliki akun, Anda bisa melihat seluruh riwayat booking dengan lebih rapi di dashboard pribadi.
                    </p>
                </details>

                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Apakah jadwal lapangan di website ini dijamin tidak bentrok (anti-dobel booking)?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        <strong>Dijamin 100% akurat.</strong> Sistem VenYou menerapkan sistem penguncian slot jam secara <em>real-time</em>. Begitu Anda memilih jam dan masuk ke tahap pembayaran, slot tersebut ditahan sementara sehingga tidak bisa diambil oleh orang lain. Setelah pembayaran terverifikasi, slot otomatis terkunci permanen.
                    </p>
                </details>

                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Berapa lama batas waktu pembayaran setelah memilih jam main?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Anda memiliki waktu penahanan slot (<em>hold window</em>) selama <strong>15 menit</strong> untuk menyelesaikan pembayaran online. Jika melebihi batas waktu tersebut, pesanan otomatis kedaluwarsa dan slot jam akan kembali tersedia untuk pemain lain.
                    </p>
                </details>

                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Berapa hari sebelumnya saya bisa memesan jadwal lapangan?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Pemesanan dapat dilakukan mulai hari ini hingga <strong>7 hari ke depan</strong>. Hal ini untuk memastikan jadwal lapangan tetap tertib dan meminimalisir pembatalan sepihak.
                    </p>
                </details>

                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Bagaimana jika saya ingin memesan durasi sewa lebih dari 1 jam?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Anda dapat langsung memilih durasi sewa (1 jam, 2 jam, 3 jam, hingga 4 jam) pada kolom pencarian katalog maupun di halaman detail venue. Sistem akan otomatis mengecek ketersediaan jam secara berurutan dan mengalkulasi total biayanya secara transparan.
                    </p>
                </details>
            </div>
        </section>

        {{-- Kategori 2: Pembayaran & E-Tiket --}}
        <section class="faq-category-section space-y-4 reveal-on-scroll" data-category="payment">
            <div class="flex items-center gap-2.5 pb-2 border-b border-line">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand font-bold text-sm">
                    <x-icon name="credit-card" class="h-4 w-4" />
                </span>
                <h2 class="text-lg font-bold font-display text-ink">
                    Pembayaran &amp; E-Tiket
                </h2>
            </div>

            <div class="space-y-3">
                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Metode pembayaran apa saja yang didukung?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        VenYou mendukung berbagai metode pembayaran otomatis melalui <strong>Payment Gateway</strong> yang kompatibel dengan seluruh aplikasi e-wallet (GoPay, OVO, Dana, ShopeePay, LinkAja), Virtual Account bank (BCA, Mandiri, BRI, BNI, dll.), serta transfer bank resmi. Semua pembayaran terverifikasi secara instan dan otomatis.
                    </p>
                </details>

                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Apa yang harus saya bawa dan tunjukkan saat tiba di lokasi venue?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Cukup tunjukkan <strong>E-Tiket atau Kode Booking</strong> (contoh: <code>BK-202611-ABCD</code>) langsung dari layar ponsel Anda ke petugas lapangan atau resepsionis. Tidak perlu dicetak di kertas. Petugas akan mencocokkan kode booking untuk mempersilakan tim Anda masuk ke lapangan.
                    </p>
                </details>

                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Bagaimana cara mengecek status booking jika saya tidak punya akun?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Anda dapat membuka menu <a href="{{ route('booking.lookup') }}" class="font-semibold text-brand hover:underline">Cek Pesanan</a> di bagian navigasi, lalu masukkan Kode Booking dan nomor telepon yang Anda gunakan saat pemesanan. Halaman status pemesanan Anda akan langsung ditampilkan.
                    </p>
                </details>

                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Apakah ada bukti pembayaran resmi yang sah untuk keperluan klaim atau pembukuan tim?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Ya. E-Tiket resmi yang diterbitkan memuat nomor referensi pembayaran unik, tanggal, rincian biaya sewa, serta stempel status <em>Terverifikasi Lunas</em> yang sah sebagai bukti transaksi.
                    </p>
                </details>
            </div>
        </section>

        {{-- Kategori 3: Pembatalan, Reschedule & Tata Tertib --}}
        <section class="faq-category-section space-y-4 reveal-on-scroll" data-category="rules">
            <div class="flex items-center gap-2.5 pb-2 border-b border-line">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand font-bold text-sm">
                    <x-icon name="shield" class="h-4 w-4" />
                </span>
                <h2 class="text-lg font-bold font-display text-ink">
                    Pembatalan, Reschedule &amp; Tata Tertib
                </h2>
            </div>

            <div class="space-y-3">
                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Bagaimana jika lapangan outdoor terkena hujan lebat atau cuaca ekstrem?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Untuk venue outdoor (seperti mini soccer atau lapangan semen), mitra venue VenYou menyediakan opsi <strong>penjadwalan ulang (reschedule) gratis tanpa potongan biaya</strong> jika pertandingan terpaksa ditunda akibat hujan deras atau cuaca tidak memungkinkan. Cukup konfirmasi langsung dengan nomor pengelola venue yang tertera di e-tiket Anda.
                    </p>
                </details>

                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Berapa menit sebelum waktu main tim saya harus tiba di venue?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Kami menyarankan tim Anda tiba <strong>15 menit sebelum waktu sewa dimulai</strong> untuk proses check-in e-tiket, ganti pakaian/sepatu, dan pemanasan agar waktu sewa lapangan Anda dapat termanfaatkan secara maksimal tanpa terpotong.
                    </p>
                </details>

                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Apakah ada aturan khusus mengenai sepatu dan perlengkapan di lapangan?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Ya. Lapangan indoor vinyl, interlock, kayu parquet, dan karpet BWF/Taraflex wajib menggunakan sepatu olahraga <em>non-marking</em> (sol karet datar). Sepatu sepak bola berpaku tajam (<em>cleats</em> besi) dilarang keras di lapangan indoor demi keselamatan bersama dan menjaga keawetan lantai.
                    </p>
                </details>

                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Apakah pesanan yang sudah terverifikasi dapat dibatalkan (refund)?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Pesanan yang sudah dibayar dan terkonfirmasi secara umum tidak dapat dibatalkan sepihak untuk pengembalian dana tunai. Namun, mitra venue memperkenankan pengalihan jadwal (reschedule) ke jam atau hari lain dengan konfirmasi minimal 24 jam sebelum jadwal bermain berlangsung.
                    </p>
                </details>
            </div>
        </section>

        {{-- Kategori 4: Kemitraan Pemilik Venue --}}
        <section class="faq-category-section space-y-4 reveal-on-scroll" data-category="partner">
            <div class="flex items-center gap-2.5 pb-2 border-b border-line">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand font-bold text-sm">
                    <x-icon name="building" class="h-4 w-4" />
                </span>
                <h2 class="text-lg font-bold font-display text-ink">
                    Kemitraan Pemilik Venue
                </h2>
            </div>

            <div class="space-y-3">
                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Saya pemilik lapangan olahraga, bagaimana cara bergabung menjadi mitra VenYou?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Sangat mudah! Anda dapat menghubungi tim kemitraan kami melalui <a href="{{ config('venyou.whatsapp_url', 'https://wa.me/6285936577552') }}" target="_blank" class="font-semibold text-brand hover:underline">WhatsApp Kemitraan ({{ config('venyou.whatsapp_display', '+62 859-3657-7552') }})</a> atau mengirimkan pesan melalui halaman <a href="{{ route('contact.index') }}" class="font-semibold text-brand hover:underline">Kontak</a>. Tim kami akan membantu mendaftarkan venue, foto lapangan, dan jam operasional Anda tanpa biaya pendaftaran awal.
                    </p>
                </details>

                <details class="faq-item group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-all duration-200 hover:border-brand/40 group-open:border-brand/50 group-open:shadow-sm">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand/40 rounded-lg">
                        <span>Berapa lama proses verifikasi hingga lapangan baru dapat dipesan oleh pemain?</span>
                        <span class="transition-transform duration-300 group-open:rotate-180 text-muted group-open:text-brand shrink-0 ml-3">
                            <x-icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Proses verifikasi profil lapangan, pengecekan fasilitas, dan sinkronisasi jadwal hanya memakan waktu <strong>1x24 jam kerja</strong> setelah data lengkap diserahkan ke tim kurasi VenYou.
                    </p>
                </details>
            </div>
        </section>
    </div>

    {{-- Box Bantuan / Kontak --}}
    <div class="mt-14 rounded-2xl border border-line bg-surface p-6 sm:p-8 shadow-soft text-center space-y-4 reveal-on-scroll">
        <h3 class="text-lg font-bold font-display text-ink">
            Masih Punya Pertanyaan Lain?
        </h3>
        <p class="text-xs sm:text-sm text-muted max-w-lg mx-auto leading-relaxed">
            Tim layanan pelanggan VenYou siap membantu Anda setiap hari untuk kendala pemesanan, pembayaran, atau pertanyaan seputar venue.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <a href="{{ route('contact.index') }}" class="btn btn-secondary text-xs sm:text-sm">
                Hubungi via Form Kontak
            </a>
            <a href="{{ config('venyou.whatsapp_url', 'https://wa.me/6285936577552') }}" target="_blank" class="btn btn-primary text-xs sm:text-sm">
                Chat WhatsApp Customer Care &rarr;
            </a>
        </div>
    </div>
</div>

{{-- Script Interaktivitas FAQ: Pencarian Real-Time, Filter Kategori, Buka/Tutup Semua --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('faq-search');
        const clearBtn = document.getElementById('faq-search-clear');
        const counterEl = document.getElementById('faq-search-counter');
        const emptyState = document.getElementById('faq-empty-state');
        const resetBtn = document.getElementById('faq-empty-reset');
        const expandAllBtn = document.getElementById('faq-expand-all');
        const collapseAllBtn = document.getElementById('faq-collapse-all');
        const filterBtns = document.querySelectorAll('.faq-filter-btn');
        const categorySections = document.querySelectorAll('.faq-category-section');
        const allItems = document.querySelectorAll('.faq-item');

        let activeCategory = 'all';

        // 1. Fungsi Filter Gabungan (Kategori + Teks Pencarian)
        function applyFilters() {
            const query = (searchInput.value || '').trim().toLowerCase();
            let visibleCount = 0;

            if (query.length > 0) {
                clearBtn.classList.remove('hidden');
                clearBtn.classList.add('flex');
            } else {
                clearBtn.classList.add('hidden');
                clearBtn.classList.remove('flex');
            }

            categorySections.forEach(section => {
                const sectionCategory = section.getAttribute('data-category');
                const categoryMatch = (activeCategory === 'all' || activeCategory === sectionCategory);

                if (!categoryMatch) {
                    section.classList.add('hidden');
                    return;
                }

                let sectionHasMatch = false;
                const itemsInSection = section.querySelectorAll('.faq-item');

                itemsInSection.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    const textMatch = !query || text.includes(query);

                    if (textMatch) {
                        item.classList.remove('hidden');
                        sectionHasMatch = true;
                        visibleCount++;

                        // Jika sedang mencari kata kunci, buka accordion agar jawaban langsung terbaca
                        if (query.length > 0) {
                            item.open = true;
                        }
                    } else {
                        item.classList.add('hidden');
                    }
                });

                if (sectionHasMatch) {
                    section.classList.remove('hidden');
                } else {
                    section.classList.add('hidden');
                }
            });

            // Tampilkan counter / empty state
            if (query.length > 0) {
                counterEl.classList.remove('hidden');
                counterEl.textContent = `Ditemukan ${visibleCount} pertanyaan terkait "${query}"`;
            } else {
                counterEl.classList.add('hidden');
            }

            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }

        // Event listener input pencarian
        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                // Tutup kembali accordion saat pencarian dibersihkan
                allItems.forEach(item => item.open = false);
                applyFilters();
                searchInput.focus();
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                searchInput.value = '';
                activeCategory = 'all';
                updateFilterBtnStyles();
                allItems.forEach(item => item.open = false);
                applyFilters();
            });
        }

        // 2. Tombol Kategori Pills
        function updateFilterBtnStyles() {
            filterBtns.forEach(btn => {
                const cat = btn.getAttribute('data-cat');
                if (cat === activeCategory) {
                    btn.className = 'faq-filter-btn shrink-0 rounded-full px-3.5 py-1.5 font-bold transition-all bg-brand text-brand-ink shadow-xs';
                } else {
                    btn.className = 'faq-filter-btn shrink-0 rounded-full border border-line bg-surface px-3.5 py-1.5 font-semibold text-muted hover:border-brand/40 hover:text-ink transition-all';
                }
            });
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                activeCategory = this.getAttribute('data-cat');
                updateFilterBtnStyles();
                applyFilters();
            });
        });

        // 3. Tombol Buka Semua & Tutup Semua
        if (expandAllBtn) {
            expandAllBtn.addEventListener('click', function () {
                allItems.forEach(item => {
                    if (!item.classList.contains('hidden')) {
                        item.open = true;
                    }
                });
            });
        }

        if (collapseAllBtn) {
            collapseAllBtn.addEventListener('click', function () {
                allItems.forEach(item => {
                    item.open = false;
                });
            });
        }
    });
</script>
@endsection
