@extends('layouts.app')

@section('title', 'Syarat & Ketentuan Layanan - ' . config('app.name', 'VenYou'))

@section('content')
<div class="mx-auto max-w-4xl py-4 sm:py-8">
    {{-- Header --}}
    <div class="border-b border-line pb-6 sm:pb-8">
        <h1 class="font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
            Syarat & Ketentuan VenYou
        </h1>
        <p class="mt-2 text-sm text-muted leading-relaxed">
            Terakhir diperbarui: 23 November 2026. Ketentuan penggunaan platform reservasi lapangan dan venue olahraga.
        </p>
    </div>

    {{-- Konten Utama --}}
    <div class="mt-8 space-y-6 text-sm leading-relaxed text-muted">
        {{-- Seksi 1: Definisi & Ketentuan Umum --}}
        <section class="card p-6 sm:p-8">
            <h2 class="border-b border-line pb-3 text-base sm:text-lg font-bold text-ink">
                1. Ketentuan Umum & Definisi
            </h2>
            <div class="mt-4 space-y-3">
                <p>
                    Platform <strong>VenYou</strong> (selanjutnya disebut "Platform") adalah sistem reservasi dan manajemen lapangan olahraga daring yang menghubungkan pengguna dengan mitra pengelola venue di wilayah Surabaya, Sidoarjo, dan Malang Raya.
                </p>
                <p>
                    Dengan mengakses, mendaftar akun, atau melakukan reservasi lapangan di VenYou, Anda menyatakan telah membaca, memahami, dan menyetujui untuk terikat dengan seluruh syarat dan ketentuan yang berlaku di Platform ini.
                </p>
            </div>
        </section>

        {{-- Seksi 2: Pendaftaran & Keamanan Akun --}}
        <section class="card p-6 sm:p-8">
            <h2 class="border-b border-line pb-3 text-base sm:text-lg font-bold text-ink">
                2. Akun Pengguna & Keamanan Data
            </h2>
            <div class="mt-4 space-y-3">
                <p>
                    Pengguna wajib memberikan informasi data diri yang benar, lengkap, dan akurat (nama lengkap, alamat email aktif, dan nomor WhatsApp) saat mendaftar atau melakukan reservasi lapangan.
                </p>
                <p>
                    Pengguna bertanggung jawab penuh atas kerahasiaan kata sandi dan seluruh aktivitas yang terjadi pada akun milik pengguna. Segala bentuk kelalaian pengguna yang mengakibatkan akses tidak sah ke akun berada di luar tanggung jawab VenYou.
                </p>
                <p>
                    VenYou berkomitmen menjaga kerahasiaan data pribadi pengguna dan tidak akan memperjualbelikan data kepada pihak ketiga tanpa persetujuan pengguna.
                </p>
            </div>
        </section>

        {{-- Seksi 3: Tata Cara Reservasi & Hold Window --}}
        <section class="card p-6 sm:p-8">
            <h2 class="border-b border-line pb-3 text-base sm:text-lg font-bold text-ink">
                3. Tata Cara Pemesanan & Penahanan Slot (Hold Window)
            </h2>
            <div class="mt-4 space-y-3">
                <p>
                    Pemesanan jadwal dan slot jam lapangan dapat dilakukan baik oleh pengguna yang masuk ke akun maupun pemesan tamu (*guest checkout*).
                </p>
                <div class="rounded-xl border border-line bg-canvas p-4 text-ink">
                    <p class="font-semibold text-ink">Batas Waktu Pembayaran (Hold Window 30 Menit):</p>
                    <p class="mt-1 text-xs sm:text-sm text-muted">
                        Setelah pesanan berhasil dibuat, slot lapangan yang Anda pilih akan ditahan selama <strong>30 menit</strong>. Jika konfirmasi pembayaran tidak diselesaikan dalam batas waktu tersebut, sistem secara otomatis membatalkan pesanan dan membuka kembali slot jam untuk umum.
                    </p>
                </div>
                <p>
                    Setiap kode pemesanan (*booking code*) bersifat unik dan menjadi bukti sah reservasi saat check-in di lokasi venue.
                </p>
            </div>
        </section>

        {{-- Seksi 4: Pembayaran & Biaya --}}
        <section class="card p-6 sm:p-8">
            <h2 class="border-b border-line pb-3 text-base sm:text-lg font-bold text-ink">
                4. Pembayaran & Biaya
            </h2>
            <div class="mt-4 space-y-3">
                <p>
                    Pembayaran resmi diproses melalui gateway pembayaran QRIS Dinamis (VINSIA Pay) atau metode pembayaran resmi yang tercantum pada invoice pemesanan.
                </p>
                <p>
                    Total biaya yang harus dibayar sudah mencakup harga sewa lapangan sesuai durasi yang dipilih. Tidak ada biaya tambahan tersembunyi selain yang tercantum pada rincian pembayaran.
                </p>
                <p>
                    Tiket reservasi digital akan diterbitkan secara otomatis segera setelah transaksi pembayaran berhasil diverifikasi oleh sistem.
                </p>
            </div>
        </section>

        {{-- Seksi 5: Pembatalan & Reschedule --}}
        <section class="card p-6 sm:p-8">
            <h2 class="border-b border-line pb-3 text-base sm:text-lg font-bold text-ink">
                5. Kebijakan Pembatalan & Reschedule (Jadwal Ulang)
            </h2>
            <div class="mt-4 space-y-3">
                <p>
                    <strong>Pembatalan Pesanan Menunggu Bayar:</strong> Pesanan yang berstatus pending/menunggu bayar dapat dibatalkan sewaktu-waktu oleh pengguna tanpa denda atau potongan biaya melalui tombol batalkan pesanan.
                </p>
                <p>
                    <strong>Kondisi Kahar & Cuaca Ekstrem (Venue Outdoor):</strong> Untuk venue outdoor (misal lapangan semen atau mini soccer terbuka), jika pertandingan tertunda akibat hujan lebat atau cuaca ekstrem yang membahayakan keselamatan, pengguna berhak mengajukan <em>reschedule</em> tanpa potongan biaya dengan berkoordinasi bersama pengelola venue.
                </p>
                <p>
                    <strong>Ketidakhadiran (No-Show):</strong> Pengguna yang tidak hadir di lokasi pada jadwal yang telah dikonfirmasi tanpa pemberitahuan sebelumnya dianggap hangus dan biaya sewa tidak dapat dikembalikan.
                </p>
            </div>
        </section>

        {{-- Seksi 6: Tata Tertib Lapangan --}}
        <section class="card p-6 sm:p-8">
            <h2 class="border-b border-line pb-3 text-base sm:text-lg font-bold text-ink">
                6. Tata Tertib & Penggunaan Fasilitas
            </h2>
            <div class="mt-4 space-y-2.5">
                <p>&bull; Pengguna wajib mengenakan sepatu dan pakaian olahraga yang sesuai (sepatu sol karet/non-marking untuk lapangan indoor badminton dan vinyl/interlock futsal).</p>
                <p>&bull; Dilarang merokok, membawa senjata tajam, atau minuman beralkohol di area lapangan olahraga.</p>
                <p>&bull; Pengguna wajib mematuhi jam mulai dan jam selesai sesuai durasi yang dipesan demi kenyamanan pemesan berikutnya.</p>
                <p>&bull; Kehilangan barang bawaan pribadi di area venue merupakan tanggung jawab masing-masing pemain.</p>
            </div>
        </section>

        {{-- Seksi 7: Bantuan & Kontak --}}
        <section class="card p-6 sm:p-8">
            <h2 class="border-b border-line pb-3 text-base sm:text-lg font-bold text-ink">
                7. Kontak & Pusat Bantuan
            </h2>
            <div class="mt-4 space-y-3">
                <p>
                    Jika Anda memiliki pertanyaan, klarifikasi, atau memerlukan bantuan terkait Syarat & Ketentuan ini, silakan hubungi tim kami:
                </p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <a href="{{ route('contact.index') }}" class="btn btn-secondary btn-sm">
                        <span>Halaman Kontak VenYou</span>
                    </a>
                    <a href="{{ url('/#faq') }}" class="btn btn-secondary btn-sm">
                        <span>Pusat Bantuan / FAQ</span>
                    </a>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
