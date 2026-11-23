@extends('layouts.app')

@section('title', 'Tanya Jawab (FAQ) - ' . config('app.name', 'VenYou'))

@section('content')
<div class="mx-auto max-w-4xl py-6 sm:py-10">
    {{-- Header --}}
    <div class="text-center max-w-2xl mx-auto space-y-3 pb-8 sm:pb-12 border-b border-line">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-soft px-3 py-1 text-xs font-bold text-brand">
            Pusat Bantuan
        </span>
        <h1 class="font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
            Pertanyaan yang Sering Diajukan
        </h1>
        <p class="text-sm text-muted leading-relaxed">
            Temukan jawaban lengkap seputar cara pemesanan, pembayaran QRIS, sistem anti-bentrok, hingga ketentuan main di lapangan mitra VenYou.
        </p>
    </div>

    {{-- Daftar FAQ per Kategori --}}
    <div class="mt-10 space-y-10">
        {{-- Kategori 1: Pemesanan & Akun --}}
        <section class="space-y-4">
            <div class="flex items-center gap-2.5 pb-2 border-b border-line">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand font-bold text-sm">
                    1
                </span>
                <h2 class="text-lg font-bold font-display text-ink">
                    Pemesanan &amp; Ketersediaan Slot
                </h2>
            </div>

            <div class="space-y-3">
                <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40" open>
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none">
                        <span>Apakah saya harus membuat akun terlebih dahulu untuk memesan lapangan?</span>
                        <span class="transition group-open:rotate-180 text-muted shrink-0 ml-3">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        <strong>Tidak wajib.</strong> Anda dapat memesan lapangan sebagai tamu (<em>guest checkout</em>) tanpa perlu mendaftar akun terlebih dahulu. Cukup masukkan nama, email, dan nomor WhatsApp aktif untuk menerima kode booking dan e-tiket Anda. Namun jika memiliki akun, Anda bisa melihat seluruh riwayat booking dengan lebih rapi di dashboard pribadi.
                    </p>
                </details>

                <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none">
                        <span>Apakah jadwal lapangan di website ini dijamin tidak bentrok (anti-dobel booking)?</span>
                        <span class="transition group-open:rotate-180 text-muted shrink-0 ml-3">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        <strong>Dijamin 100% akurat.</strong> Sistem VenYou menerapkan sistem penguncian slot jam secara <em>real-time</em>. Begitu Anda memilih jam dan masuk ke tahap pembayaran, slot tersebut ditahan sementara sehingga tidak bisa diambil oleh orang lain. Setelah pembayaran terverifikasi, slot otomatis terkunci permanen.
                    </p>
                </details>

                <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none">
                        <span>Berapa lama batas waktu pembayaran setelah memilih jam main?</span>
                        <span class="transition group-open:rotate-180 text-muted shrink-0 ml-3">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Anda memiliki waktu penahanan slot (<em>hold window</em>) selama <strong>15 menit</strong> untuk menyelesaikan pembayaran dan mengunggah bukti bayar. Jika melebihi batas waktu tersebut, pesanan otomatis kedaluwarsa dan slot jam akan kembali tersedia untuk pemain lain.
                    </p>
                </details>

                <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none">
                        <span>Berapa hari sebelumnya saya bisa memesan jadwal lapangan?</span>
                        <span class="transition group-open:rotate-180 text-muted shrink-0 ml-3">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Pemesanan dapat dilakukan mulai hari ini hingga <strong>7 hari ke depan</strong>. Hal ini untuk memastikan jadwal lapangan tetap tertib dan meminimalisir pembatalan sepihak.
                    </p>
                </details>
            </div>
        </section>

        {{-- Kategori 2: Pembayaran & E-Tiket --}}
        <section class="space-y-4">
            <div class="flex items-center gap-2.5 pb-2 border-b border-line">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand font-bold text-sm">
                    2
                </span>
                <h2 class="text-lg font-bold font-display text-ink">
                    Pembayaran &amp; E-Tiket
                </h2>
            </div>

            <div class="space-y-3">
                <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40" open>
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none">
                        <span>Metode pembayaran apa saja yang didukung?</span>
                        <span class="transition group-open:rotate-180 text-muted shrink-0 ml-3">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        VenYou mendukung pembayaran instan via <strong>QRIS</strong> yang kompatibel dengan seluruh aplikasi e-wallet (GoPay, OVO, Dana, ShopeePay, LinkAja) serta aplikasi Mobile Banking (BCA, Mandiri, BRI, BNI, dll.). Anda juga dapat melakukan transfer langsung ke rekening bank mitra yang tertera di halaman checkout.
                    </p>
                </details>

                <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none">
                        <span>Apa yang harus saya bawa dan tunjukkan saat tiba di lokasi venue?</span>
                        <span class="transition group-open:rotate-180 text-muted shrink-0 ml-3">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Cukup tunjukkan <strong>E-Tiket atau Kode Booking</strong> (contoh: <code>BK-202611-ABCD</code>) langsung dari layar ponsel Anda ke petugas lapangan atau resepsionis. Tidak perlu dicetak di kertas. Petugas akan mencocokkan kode booking untuk mempersilakan tim Anda masuk ke lapangan.
                    </p>
                </details>

                <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none">
                        <span>Bagaimana cara mengecek status booking jika saya tidak punya akun?</span>
                        <span class="transition group-open:rotate-180 text-muted shrink-0 ml-3">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Anda dapat membuka menu <a href="{{ route('booking.lookup') }}" class="font-semibold text-brand hover:underline">Cek Pesanan</a> di bagian navigasi, lalu masukkan Kode Booking dan nomor telepon yang Anda gunakan saat pemesanan. Halaman status pemesanan Anda akan langsung ditampilkan.
                    </p>
                </details>
            </div>
        </section>

        {{-- Kategori 3: Pembatalan, Reschedule & Tata Tertib --}}
        <section class="space-y-4">
            <div class="flex items-center gap-2.5 pb-2 border-b border-line">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand font-bold text-sm">
                    3
                </span>
                <h2 class="text-lg font-bold font-display text-ink">
                    Pembatalan, Reschedule &amp; Tata Tertib
                </h2>
            </div>

            <div class="space-y-3">
                <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40" open>
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none">
                        <span>Bagaimana jika lapangan outdoor terkena hujan lebat atau cuaca ekstrem?</span>
                        <span class="transition group-open:rotate-180 text-muted shrink-0 ml-3">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Untuk venue outdoor (seperti mini soccer atau lapangan semen), mitra venue VenYou menyediakan opsi <strong>penjadwalan ulang (reschedule) gratis tanpa potongan biaya</strong> jika pertandingan terpaksa ditunda akibat hujan deras atau banjir. Cukup konfirmasi langsung dengan nomor pengelola venue yang tertera di e-tiket Anda.
                    </p>
                </details>

                <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none">
                        <span>Berapa menit sebelum waktu main tim saya harus tiba di venue?</span>
                        <span class="transition group-open:rotate-180 text-muted shrink-0 ml-3">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Kami menyarankan tim Anda tiba <strong>15 menit sebelum waktu sewa dimulai</strong> untuk proses check-in e-tiket, ganti pakaian/sepatu, dan pemanasan agar waktu sewa lapangan Anda dapat termanfaatkan secara maksimal tanpa terpotong.
                    </p>
                </details>

                <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none">
                        <span>Apakah ada aturan khusus mengenai sepatu dan perlengkapan di lapangan?</span>
                        <span class="transition group-open:rotate-180 text-muted shrink-0 ml-3">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Ya. Lapangan indoor vinyl, interlock, kayu maple, dan karpet Taraflex wajib menggunakan sepatu olahraga <em>non-marking</em> (sol datar/karet). Sepatu sepak bola berpaku (<em>cleats</em>) dilarang keras di lapangan sintetis indoor atau interlock demi keselamatan dan menjaga keawetan lantai.
                    </p>
                </details>
            </div>
        </section>

        {{-- Kategori 4: Kemitraan Pemilik Venue --}}
        <section class="space-y-4">
            <div class="flex items-center gap-2.5 pb-2 border-b border-line">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand font-bold text-sm">
                    4
                </span>
                <h2 class="text-lg font-bold font-display text-ink">
                    Kemitraan Pemilik Venue
                </h2>
            </div>

            <div class="space-y-3">
                <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40">
                    <summary class="flex items-center justify-between font-display font-bold text-sm sm:text-base text-ink list-none">
                        <span>Saya pemilik lapangan olahraga, bagaimana cara bergabung menjadi mitra VenYou?</span>
                        <span class="transition group-open:rotate-180 text-muted shrink-0 ml-3">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                        Sangat mudah! Anda dapat menghubungi tim kemitraan kami melalui <a href="https://wa.me/" target="_blank" class="font-semibold text-brand hover:underline">WhatsApp Kemitraan</a> atau mengirimkan pesan melalui halaman <a href="{{ route('contact.index') }}" class="font-semibold text-brand hover:underline">Kontak</a>. Tim kami akan membantu mendaftarkan venue, foto lapangan, dan jam operasional Anda tanpa biaya setup awal.
                    </p>
                </details>
            </div>
        </section>
    </div>

    {{-- Box Bantuan / Kontak --}}
    <div class="mt-14 rounded-2xl border border-line bg-surface p-6 sm:p-8 shadow-soft text-center space-y-4">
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
            <a href="https://wa.me/" target="_blank" class="btn btn-primary text-xs sm:text-sm">
                Chat WhatsApp Customer Care &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
