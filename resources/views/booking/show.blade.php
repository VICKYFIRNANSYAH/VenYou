@extends('layouts.app')

@section('title', 'Pesanan '.$booking->code.' - '.config('app.name', 'VenYou'))

@section('content')
    @php
        use App\Support\Format;

        $timeRange = Format::hour($booking->startHour()).' – '.Format::hour($booking->endHour());
        $dateParam = $booking->booking_date->toDateString();
        $rebookUrl = route('venues.show', ['venue' => $venue->slug, 'date' => max($dateParam, now()->toDateString()), 'duration' => $booking->duration_hours]).'#jadwal';
        $isPending = $status === 'pending';
    @endphp

    <div class="mx-auto max-w-5xl space-y-6">
        <ol class="flex items-center gap-3 text-xs font-semibold" aria-label="Langkah pemesanan">
            <li class="flex items-center gap-2 text-muted"><span class="flex h-6 w-6 items-center justify-center rounded-full bg-success/15 text-success"><x-icon name="check-circle" class="h-3.5 w-3.5" /></span> Pilih jadwal</li>
            <li class="h-px w-8 bg-line"></li>
            <li class="flex items-center gap-2 text-muted"><span class="flex h-6 w-6 items-center justify-center rounded-full bg-success/15 text-success"><x-icon name="check-circle" class="h-3.5 w-3.5" /></span> Data pemesan</li>
            <li class="h-px w-8 bg-line"></li>
            <li class="flex items-center gap-2 {{ $isPending ? 'text-ink' : 'text-muted' }}"><span class="flex h-6 w-6 items-center justify-center rounded-full {{ $isPending ? 'bg-brand text-brand-ink' : 'bg-success/15 text-success' }}">{{ $isPending ? '3' : '✓' }}</span> Pembayaran</li>
        </ol>

        <div class="grid items-start gap-6 lg:grid-cols-12">
            {{-- Status --}}
            <div class="space-y-6 lg:col-span-7">
                <section class="card overflow-hidden">
                    @if ($isPending)
                        <div class="bg-warning/10 px-6 py-5">
                            <x-admin.status value="pending" />
                            <h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-ink">Menunggu pembayaran</h1>
                            <p class="mt-1 text-sm text-muted">Slot {{ Format::dateLong($booking->booking_date) }}, {{ $timeRange }} sedang ditahan untukmu.</p>
                        </div>
                        <div class="space-y-4 p-6">
                            <div class="flex items-center justify-between rounded-xl border border-line bg-canvas px-4 py-3">
                                <span class="flex items-center gap-2 text-sm text-muted"><x-icon name="clock" class="h-4 w-4 text-warning" /> Selesaikan dalam</span>
                                <span class="font-display text-2xl font-bold text-ink tabular" data-countdown="{{ $booking->expires_at->toIso8601String() }}">--:--</span>
                            </div>

                            <div class="rounded-xl border border-line p-4">
                                <p class="text-sm font-semibold text-ink">Metode pembayaran</p>
                                <p class="mt-1 text-xs leading-relaxed text-muted">Bayar online melalui Payment Gateway (Virtual Account, E-Wallet, dan transfer otomatis). Setelah pembayaran berhasil, status pesanan otomatis terkonfirmasi.</p>
                                <button type="button" id="pay-button" class="btn btn-primary mt-3 w-full">Bayar Sekarang</button>
                                <button type="button" id="check-status-button" class="btn btn-secondary mt-2 w-full text-xs">
                                    <x-icon name="arrow-path" class="h-3.5 w-3.5" />
                                    <span>Sudah Bayar? Periksa Status</span>
                                </button>
                                <p id="pay-error" class="mt-2 hidden text-xs text-danger"></p>
                            </div>
                        </div>
                    @elseif ($status === 'confirmed' || $status === 'checked' || $status === 'completed')
                        <div class="{{ $status === 'completed' ? 'bg-canvas' : 'bg-success/10' }} px-6 py-5">
                            <x-admin.status :value="$status" />
                            @if ($status === 'checked')
                                <h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-ink">Sedang Bermain</h1>
                                <p class="mt-1 text-sm text-muted">Tiket telah diverifikasi. Sesi bermain Anda di lapangan sedang berlangsung hingga jam sewa berakhir.</p>
                            @elseif ($status === 'completed')
                                <h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-ink">Sesi Selesai</h1>
                                <p class="mt-1 text-sm text-muted">Waktu sewa lapangan Anda telah berakhir. Terima kasih telah memesan melalui VenYou.</p>
                            @else
                                <h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-ink">Pesanan terkonfirmasi</h1>
                                <p class="mt-1 text-sm text-muted">Tunjukkan QR Code atau kode booking ini kepada petugas venue saat tiba untuk verifikasi kehadiran.</p>
                            @endif
                        </div>
                        <div class="p-6 flex flex-col sm:flex-row items-center gap-6 border-t border-line bg-canvas/30">
                            <div class="bg-white p-3 rounded-2xl shadow-sm border border-line flex flex-col items-center">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($booking->code) }}" 
                                     alt="QR Code Tiket {{ $booking->code }}" 
                                     class="h-36 w-36 object-contain"
                                     loading="lazy">
                                <span class="text-[10px] text-muted font-mono mt-1 font-semibold">{{ $booking->code }}</span>
                            </div>
                            <div class="space-y-1.5 text-center sm:text-left flex-1">
                                <span class="badge badge-success text-xs font-semibold inline-flex items-center gap-1">
                                    <x-icon name="check-circle" class="h-3.5 w-3.5" /> Pembayaran Lunas (Gateway)
                                </span>
                                <h3 class="text-sm font-bold text-ink">E-Tiket Masuk Venue</h3>
                                <p class="text-xs text-muted leading-relaxed">
                                    Petugas venue akan memindai QR Code ini untuk verifikasi kehadiran dan akses langsung ke lapangan.
                                </p>
                                @if ($status === 'checked')
                                    <div class="mt-2 inline-flex items-center gap-1.5 text-xs text-success font-semibold bg-success/10 px-2.5 py-1 rounded-lg">
                                        <x-icon name="check-circle" class="h-4 w-4" /> Sudah Check-in di Venue · Sedang Bermain
                                    </div>
                                @elseif ($status === 'completed')
                                    <div class="mt-2 inline-flex items-center gap-1.5 text-xs text-muted font-semibold bg-canvas px-2.5 py-1 rounded-lg border border-line">
                                        <x-icon name="check-circle" class="h-4 w-4 text-muted" /> Sesi Bermain Telah Selesai
                                    </div>
                                @else
                                    <div class="mt-2 inline-flex items-center gap-1.5 text-[11px] text-muted">
                                        <x-icon name="info" class="h-3.5 w-3.5 text-subtle" /> Pesanan lunas bersifat final dan jadwal terkunci (tidak dapat dibatalkan).
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="bg-danger/10 px-6 py-5">
                            <x-admin.status value="cancelled" />
                            <h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-ink">Pesanan dibatalkan</h1>
                            <p class="mt-1 text-sm text-muted">Slot ini sudah dilepas dan bisa dipesan orang lain. Kamu bisa memesan jadwal lain kapan saja.</p>
                        </div>
                        <div class="p-6"><a href="{{ $rebookUrl }}" class="btn btn-primary">Pesan jadwal lain</a></div>
                    @endif
                </section>

                @if ($booking->canBeCancelled())
                    <details class="card group p-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-semibold text-ink">
                            Batalkan pesanan <x-icon name="chevron-down" class="h-4 w-4 text-subtle transition-transform group-open:rotate-180" />
                        </summary>
                        <p class="mt-3 text-xs text-muted">Pesanan akan dibatalkan dan slot langsung terbuka untuk pemain lain. Tindakan ini tidak dapat diurungkan.</p>
                        <form method="POST" action="{{ URL::signedRoute('booking.cancel', ['booking' => $booking->code]) }}" class="mt-3">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Ya, batalkan pesanan</button>
                        </form>
                    </details>
                @endif
            </div>

            {{-- Rincian --}}
            <aside class="card overflow-hidden lg:col-span-5">
                <div class="border-b border-line bg-canvas px-5 py-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-muted">Kode booking</p>
                    <p class="font-display text-2xl font-extrabold tracking-wider text-ink tabular">{{ $booking->code }}</p>
                </div>

                <dl class="space-y-3 p-5 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-muted">Venue</dt><dd class="text-right font-semibold text-ink">{{ $venue->name }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-muted">Lapangan</dt><dd class="text-right font-semibold text-ink">{{ $court->name }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-muted">Tanggal</dt><dd class="text-right font-semibold text-ink">{{ Format::dateLong($booking->booking_date) }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-muted">Jam main</dt><dd class="text-right font-semibold text-ink tabular">{{ $timeRange }} ({{ $booking->duration_hours }} jam)</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-muted">Pemesan</dt><dd class="text-right font-semibold text-ink">{{ $booking->customer_name }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-muted">WhatsApp</dt><dd class="text-right font-semibold text-ink tabular">{{ $booking->customer_phone }}</dd></div>
                    @if ($booking->notes)
                        <div class="flex justify-between gap-4"><dt class="text-muted">Catatan</dt><dd class="text-right text-ink">{{ $booking->notes }}</dd></div>
                    @endif
                    <div class="flex items-end justify-between gap-4 border-t border-dashed border-line pt-3">
                        <dt class="font-semibold text-ink">Total</dt>
                        <dd class="font-display text-2xl font-bold text-brand tabular">{{ Format::rupiah($booking->total_amount) }}</dd>
                    </div>
                </dl>

                <p class="border-t border-line bg-canvas px-5 py-3 text-[11px] leading-relaxed text-muted">
                    Simpan halaman ini. Kamu juga bisa membukanya lagi lewat <a href="{{ route('booking.lookup') }}" class="font-semibold text-brand hover:underline">Cek Pesanan</a> dengan kode booking dan nomor WhatsApp.
                </p>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
@if ($isPending)
<script src="{{ config('vinsiapay.snap_js') }}"
        data-client-key="{{ config('vinsiapay.client_key') }}"></script>
<script>
(function () {
    const btn = document.getElementById('pay-button');
    const err = document.getElementById('pay-error');
    if (!btn) return;

    function showError(msg) {
        if (!err) return;
        err.textContent = msg;
        err.classList.remove('hidden');
    }

    btn.addEventListener('click', async function () {
        btn.disabled = true;
        btn.textContent = 'Menyiapkan pembayaran…';
        err && err.classList.add('hidden');
        try {
            const res = await fetch(@json(URL::signedRoute('payment.create', ['booking' => $booking->code])), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json',
                },
            });
            const data = await res.json();
            if (!res.ok || !data.token) throw new Error(data.message || 'Gagal membuat transaksi.');

            if (data.confirmed || data.status === 'paid') {
                window.location.reload();
                return;
            }

            window.snap.pay(data.token, {
                onSuccess: function (result) {
                    window.location.reload();
                },
                onPending: function (result) {
                    window.location.reload();
                },
                onError: function (result) {
                    showError('Pembayaran belum berhasil atau ditutup. Silakan coba lagi.');
                },
                onClose: function () {
                    window.location.reload();
                },
            });
        } catch (e) {
            showError(e.message || 'Terjadi kesalahan. Silakan coba lagi.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Bayar Sekarang';
        }
    });

    const checkBtn = document.getElementById('check-status-button');
    if (checkBtn) {
        checkBtn.addEventListener('click', async function () {
            checkBtn.disabled = true;
            checkBtn.textContent = 'Memeriksa status gateway…';
            err && err.classList.add('hidden');
            try {
                const res = await fetch(@json(URL::signedRoute('payment.status', ['booking' => $booking->code])), {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.booking_status === 'confirmed' || data.local === 'paid') {
                    window.location.reload();
                    return;
                }
                showError('Status pembayaran belum terkonfirmasi oleh gateway. Jika baru saja transfer/scan, tunggu sebentar lalu klik periksa status lagi.');
            } catch (e) {
                window.location.reload();
            } finally {
                checkBtn.disabled = false;
                checkBtn.innerHTML = '<span>Sudah Bayar? Periksa Status</span>';
            }
        });
    }

    // Rekonsiliasi pasif: periksa status ke gateway saat halaman pertama kali dibuka
    fetch(@json(URL::signedRoute('payment.status', ['booking' => $booking->code])), {
        headers: { 'Accept': 'application/json' }
    }).then(res => res.json()).then(data => {
        if (data.booking_status === 'confirmed' || data.local === 'paid') {
            window.location.reload();
        }
    }).catch(() => {});
})();
</script>
@endif
@endpush
