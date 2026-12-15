@extends('layouts.app')

@section('title', 'Data Pemesan - '.$venue->name.' - '.config('app.name', 'VenYou'))

@section('content')
    @php
        use App\Support\Format;

        $timeRange = Format::hour($start).' – '.Format::hour($start + $duration);
        $backUrl = route('venues.show', ['venue' => $venue->slug, 'date' => $date->toDateString(), 'duration' => $duration]).'#jadwal';
    @endphp

    <div class="mx-auto max-w-5xl space-y-6">
        {{-- Langkah --}}
        <ol class="flex items-center gap-3 text-xs font-semibold" aria-label="Langkah pemesanan">
            <li class="flex items-center gap-2 text-muted"><span class="flex h-6 w-6 items-center justify-center rounded bg-success/15 text-success"><x-icon name="check-circle" class="h-3.5 w-3.5" /></span> Pilih jadwal</li>
            <li class="h-px w-8 bg-line"></li>
            <li class="flex items-center gap-2 text-ink"><span class="flex h-6 w-6 items-center justify-center rounded bg-brand text-brand-ink">2</span> Data pemesan</li>
            <li class="h-px w-8 bg-line"></li>
            <li class="flex items-center gap-2 text-muted"><span class="flex h-6 w-6 items-center justify-center rounded border border-line">3</span> Pembayaran</li>
        </ol>

        <div>
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted hover:text-brand"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Ubah jadwal</a>
            <h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Lengkapi data pemesan</h1>
        </div>

        <div class="grid items-start gap-6 lg:grid-cols-12">
            {{-- Form --}}
            <form method="POST" action="{{ route('booking.store') }}" class="card space-y-5 p-6 lg:col-span-7" novalidate>
                @csrf
                <input type="hidden" name="court_id" value="{{ $court->id }}">
                <input type="hidden" name="date" value="{{ $date->toDateString() }}">
                <input type="hidden" name="start_hour" value="{{ $start }}">
                <input type="hidden" name="duration" value="{{ $duration }}">

                <div>
                    <label for="customer_name" class="label">Nama lengkap</label>
                    <input id="customer_name" name="customer_name" type="text" autocomplete="name" required maxlength="80"
                           value="{{ old('customer_name', $user?->name) }}" placeholder="Nama sesuai identitas"
                           class="input @error('customer_name') !border-danger @enderror">
                    @error('customer_name') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="customer_phone" class="label">Nomor WhatsApp</label>
                        <input id="customer_phone" name="customer_phone" type="tel" inputmode="tel" autocomplete="tel" required maxlength="20"
                               value="{{ old('customer_phone', $user?->phone) }}" placeholder="081234567890"
                               class="input @error('customer_phone') !border-danger @enderror">
                        @error('customer_phone') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @else <p class="hint">Dipakai untuk konfirmasi pesanan.</p> @enderror
                    </div>
                    <div>
                        <label for="customer_email" class="label">Email</label>
                        <input id="customer_email" name="customer_email" type="email" autocomplete="email" required maxlength="120"
                               value="{{ old('customer_email', $user?->email) }}" placeholder="nama@email.com"
                               class="input @error('customer_email') !border-danger @enderror">
                        @error('customer_email') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="notes" class="label">Catatan untuk pengelola <span class="font-normal text-subtle">(opsional)</span></label>
                    <textarea id="notes" name="notes" rows="3" maxlength="300" placeholder="Contoh: kami datang 10 orang, butuh bola cadangan."
                              class="input resize-none">{{ old('notes') }}</textarea>
                    @error('notes') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line bg-canvas p-3.5 text-xs leading-relaxed text-muted">
                    <input type="checkbox" name="agree" value="1" @checked(old('agree')) class="mt-0.5 h-4 w-4 shrink-0 accent-brand">
                    <span>Saya menyetujui <a href="{{ route('terms') }}" target="_blank" class="text-brand hover:underline font-semibold">syarat &amp; ketentuan</a> pemesanan: pesanan yang belum dibayar dalam {{ $holdMinutes }} menit akan dibatalkan otomatis dan slot dibuka kembali.</span>
                </label>
                @error('agree') <p class="-mt-3 text-xs text-danger">{{ $message }}</p> @enderror

                <button type="submit" class="btn btn-primary w-full !py-3 text-base">
                    Buat Pesanan <x-icon name="chevron-right" class="h-4 w-4" />
                </button>
                <p class="text-center text-[11px] text-subtle">Pembayaran dilakukan setelah pesanan dibuat. Slot ditahan {{ $holdMinutes }} menit untukmu.</p>
                @include('booking._simulasi')
            </form>

            {{-- Ringkasan --}}
            <aside class="card overflow-hidden lg:sticky lg:top-24 lg:col-span-5">
                <div class="relative h-36 bg-line">
                    <img src="{{ $venue->image_url }}" alt="{{ $venue->name }}" class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 bg-linear-to-t from-brand-950/70 to-transparent"></div>
                    <div class="absolute bottom-3 left-4 right-4">
                        <span class="badge bg-brand text-brand-ink">{{ $venue->sport_label }}</span>
                        <p class="mt-1.5 text-base font-bold leading-tight text-white">{{ $venue->name }}</p>
                    </div>
                </div>

                <dl class="space-y-3 p-5 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-muted">Lapangan</dt><dd class="text-right font-semibold text-ink">{{ $court->name }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-muted">Tanggal</dt><dd class="text-right font-semibold text-ink">{{ Format::dateLong($date) }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-muted">Jam main</dt><dd class="text-right font-semibold text-ink tabular">{{ $timeRange }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-muted">Durasi</dt><dd class="text-right font-semibold text-ink">{{ $duration }} jam</dd></div>

                    <div class="space-y-2 border-t border-dashed border-line pt-3">
                        <div class="flex justify-between gap-4 text-xs text-muted"><span>{{ Format::rupiah($court->price_per_hour) }} &times; {{ $duration }} jam</span><span class="tabular">{{ Format::rupiah($total) }}</span></div>
                        <div class="flex items-end justify-between gap-4"><dt class="font-semibold text-ink">Total bayar</dt><dd class="font-display text-2xl font-bold text-brand tabular">{{ Format::rupiah($total) }}</dd></div>
                    </div>
                </dl>
            </aside>
        </div>
    </div>
@endsection
