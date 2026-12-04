@extends('layouts.app')

@section('title', 'Profil Saya - '.config('app.name', 'VenYou'))

@section('content')
@php
    use App\Support\Format;
@endphp

<div class="mx-auto max-w-5xl py-8 px-4 sm:px-6 lg:px-8">
    {{-- Header Pengguna --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-line pb-6">
        <div class="flex items-center gap-4">
            <div class="relative">
                @if ($user->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-full object-cover ring-2 ring-line">
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-brand text-xl font-bold text-brand-ink ring-2 ring-line">
                        {{ $initials }}
                    </div>
                @endif
            </div>
            <div>
                <h1 class="text-2xl font-bold text-ink">{{ $user->name }}</h1>
                <p class="text-xs sm:text-sm text-muted flex flex-wrap items-center gap-2 mt-0.5">
                    <span>{{ $user->email }}</span>
                    @if ($user->phone)
                        <span>&bull;</span>
                        <span>{{ $user->phone }}</span>
                    @endif
                    <span>&bull;</span>
                    <span class="badge {{ ($user->role ?? 'customer') === 'admin' ? 'badge-brand' : 'badge-neutral' }} !text-[10px] !py-0 !px-2">
                        {{ ($user->role ?? 'customer') === 'admin' ? 'Admin' : 'Customer' }}
                    </span>
                </p>
            </div>
        </div>

        <div>
            <a href="{{ route('venues.index') }}" class="btn btn-primary inline-flex items-center gap-2 shadow-xs">
                <x-icon name="plus" class="h-4 w-4" />
                <span>Booking Lapangan</span>
            </a>
        </div>
    </div>

    {{-- Navigasi Tab Profil & Riwayat Booking --}}
    <div class="border-b border-line mb-8 flex gap-2 overflow-x-auto whitespace-nowrap">
        <a href="{{ route('profile.edit', ['tab' => 'profil']) }}"
           class="pb-3 px-4 font-semibold text-sm border-b-2 transition-colors flex items-center gap-2 {{ $activeTab === 'profil' ? 'border-brand text-brand' : 'border-transparent text-muted hover:text-ink' }}">
            <x-icon name="user" class="h-4 w-4" />
            <span>Profil &amp; Keamanan</span>
        </a>
        <a href="{{ route('profile.edit', ['tab' => 'pesanan']) }}"
           class="pb-3 px-4 font-semibold text-sm border-b-2 transition-colors flex items-center gap-2 {{ $activeTab === 'pesanan' ? 'border-brand text-brand' : 'border-transparent text-muted hover:text-ink' }}">
            <x-icon name="history" class="h-4 w-4" />
            <span>Riwayat Booking</span>
            @if ($stats['totalBookings'] > 0)
                <span class="rounded-full bg-brand-soft px-2 py-0.5 text-xs font-bold text-brand">
                    {{ $stats['totalBookings'] }}
                </span>
            @endif
        </a>
    </div>

    @if ($activeTab === 'pesanan')
        {{-- ==================== TAB RIWAYAT BOOKING ==================== --}}
        <div class="space-y-6">
            @include('profile._review-dialog')

            {{-- 4 Kartu Statistik Ringkas --}}
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="card p-4">
                    <div class="flex items-center justify-between text-muted text-xs font-semibold">
                        <span>Total Booking</span>
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-soft text-brand"><x-icon name="calendar" class="h-4 w-4" /></span>
                    </div>
                    <p class="mt-2 text-xl font-bold text-ink">{{ Format::number($stats['totalBookings']) }}</p>
                    <p class="text-[11px] text-muted">Semua pesanan</p>
                </div>

                <div class="card p-4">
                    <div class="flex items-center justify-between text-muted text-xs font-semibold">
                        <span>Jadwal Mendatang</span>
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-soft text-brand"><x-icon name="clock" class="h-4 w-4" /></span>
                    </div>
                    <p class="mt-2 text-xl font-bold text-ink">{{ Format::number($stats['upcomingBookings']) }}</p>
                    <p class="text-[11px] text-muted">Sesi aktif belum selesai</p>
                </div>

                <div class="card p-4">
                    <div class="flex items-center justify-between text-muted text-xs font-semibold">
                        <span>Menunggu Bayar</span>
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-warning/10 text-warning"><x-icon name="credit-card" class="h-4 w-4" /></span>
                    </div>
                    <p class="mt-2 text-xl font-bold text-ink">{{ Format::number($stats['pendingPayments']) }}</p>
                    <p class="text-[11px] text-muted">Belum terbayar</p>
                </div>

                <div class="card p-4">
                    <div class="flex items-center justify-between text-muted text-xs font-semibold">
                        <span>Selesai Main</span>
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-success/10 text-success"><x-icon name="check" class="h-4 w-4" /></span>
                    </div>
                    <p class="mt-2 text-xl font-bold text-ink">{{ Format::number($stats['completedBookings']) }}</p>
                    <p class="text-[11px] text-muted">Reservasi sukses</p>
                </div>
            </div>

            {{-- Filter & Pencarian --}}
            <div class="card p-4">
                <form method="GET" action="{{ route('profile.edit') }}" class="flex flex-wrap items-center gap-3">
                    <input type="hidden" name="tab" value="pesanan">
                    <div class="flex-1 min-w-[220px]">
                        <div class="relative">
                            <x-icon name="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-subtle" />
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Cari kode booking, venue, lapangan..."
                                   class="input pl-9 w-full !text-xs sm:!text-sm">
                        </div>
                    </div>

                    <div class="min-w-[160px]">
                        <select name="status" class="input w-full !text-xs sm:!text-sm">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                            <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Pembayaran Lunas</option>
                            <option value="checked" {{ request('status') === 'checked' ? 'selected' : '' }}>Sedang Bermain</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            <option value="noshow" {{ request('status') === 'noshow' ? 'selected' : '' }}>Tidak Hadir</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary !text-xs sm:!text-sm">
                        <x-icon name="filter" class="h-3.5 w-3.5" />
                        <span>Filter</span>
                    </button>

                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('profile.edit', ['tab' => 'pesanan']) }}" class="btn btn-secondary !text-xs sm:!text-sm">
                            <x-icon name="x" class="h-3.5 w-3.5" />
                            <span>Reset</span>
                        </a>
                    @endif
                </form>
            </div>

            {{-- Daftar Riwayat Booking --}}
            @if ($bookings->isEmpty())
                <div class="card p-12 text-center">
                    <x-icon name="calendar" class="mx-auto h-12 w-12 text-subtle" />
                    <h3 class="mt-4 text-base font-semibold text-ink">Belum ada riwayat booking</h3>
                    <p class="mt-1 text-xs text-muted max-w-sm mx-auto">
                        @if (request()->hasAny(['search', 'status']))
                            Tidak ditemukan booking yang sesuai dengan kriteria filter.
                        @else
                            Anda belum pernah melakukan booking lapangan. Cari venue favorit dan buat reservasi sekarang!
                        @endif
                    </p>
                    <a href="{{ route('venues.index') }}" class="mt-4 inline-flex items-center gap-1.5 btn btn-primary !text-xs">
                        <x-icon name="plus" class="h-3.5 w-3.5" />
                        <span>Booking Sekarang</span>
                    </a>
                </div>
            @else
                <div class="card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table id="tabel-booking-customer" class="data-table w-full text-left text-xs sm:text-sm">
                            <thead class="bg-canvas border-b border-line text-xs font-semibold text-muted uppercase tracking-wider">
                                <tr>
                                    <th class="px-5 py-3">Kode Booking</th>
                                    <th class="px-5 py-3">Venue &amp; Lapangan</th>
                                    <th class="px-5 py-3">Jadwal Main</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Total Biaya</th>
                                    <th class="px-5 py-3 text-right" data-sortable="false">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($bookings as $b)
                                    @php $bookingShowUrl = URL::signedRoute('booking.show', ['booking' => $b->code]); @endphp
                                    <tr class="hover:bg-canvas/60 transition-colors">
                                        <td class="px-5 py-3.5 font-mono font-semibold text-ink" data-sort-value="{{ $b->created_at?->timestamp ?? 0 }}">
                                            <a href="{{ $bookingShowUrl }}" class="hover:text-brand transition-colors">
                                                {{ $b->code }}
                                            </a>
                                            <span class="block text-[11px] font-sans font-normal text-muted">
                                                {{ $b->created_at->format('d/m/Y H:i') }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <p class="font-semibold text-ink">{{ $b->court?->venue?->name ?? 'Venue' }}</p>
                                            <p class="text-xs text-muted">{{ $b->court?->name ?? 'Lapangan' }}</p>
                                        </td>
                                        <td class="px-5 py-3.5" data-sort-value="{{ $b->booking_date->format('Y-m-d') }} {{ $b->start_time }}">
                                            <p class="font-medium text-ink">{{ $b->booking_date->format('d M Y') }}</p>
                                            <p class="text-xs text-muted">{{ substr($b->start_time, 0, 5) }} &ndash; {{ substr($b->end_time, 0, 5) }} WIB</p>
                                        </td>
                                        <td class="px-5 py-3.5" data-sort-value="{{ $b->displayStatus() }}">
                                            <x-admin.status :value="$b->displayStatus()" />
                                        </td>
                                        <td class="px-5 py-3.5 text-right font-mono font-semibold text-ink" data-sort-value="{{ (int) $b->total_amount }}">
                                            {{ Format::rupiah($b->total_amount) }}
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <div class="flex flex-wrap items-center justify-end gap-1.5">
                                                @if ($b->displayStatus() === 'completed' && $b->court?->venue)
                                                    @php $rv = $b->review; @endphp
                                                    <button type="button" data-review-open
                                                            data-venue="{{ $b->court->venue->name }}"
                                                            data-action="{{ $rv ? route('reviews.update', $rv) : route('reviews.store', $b->code) }}"
                                                            data-method="{{ $rv ? 'PUT' : 'POST' }}"
                                                            data-delete="{{ $rv ? route('reviews.destroy', $rv) : '' }}"
                                                            data-rating="{{ $rv?->rating ?? 0 }}"
                                                            data-comment="{{ $rv?->comment ?? '' }}"
                                                            class="btn {{ $rv ? 'btn-secondary' : 'btn-primary' }} !py-1 !px-2.5 !text-xs inline-flex items-center gap-1">
                                                        <span aria-hidden="true">&#9733;</span>
                                                        <span>{{ $rv ? 'Ulasan Anda ('.$rv->rating.'/5)' : 'Beri Ulasan' }}</span>
                                                    </button>
                                                @endif
                                                <a href="{{ $bookingShowUrl }}"
                                                   class="btn btn-secondary !py-1 !px-2.5 !text-xs inline-flex items-center gap-1">
                                                    <x-icon name="ticket" class="h-3.5 w-3.5" />
                                                    <span>E-Tiket</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($bookings->hasPages())
                        <div class="p-4 border-t border-line">
                            {{ $bookings->links() }}
                        </div>
                    @endif
                </div>
            @endif
        </div>

    @else
        {{-- ==================== TAB PROFIL & KEAMANAN ==================== --}}
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-6" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Foto Profil --}}
            <div class="card p-6">
                <h2 class="mb-4 text-base font-semibold text-ink">Foto Profil</h2>
                <div class="flex items-center gap-4">
                    <div class="relative">
                        @if ($user->avatarUrl())
                            <img id="avatar-preview-img" src="{{ $user->avatarUrl() }}" alt="Avatar" class="h-20 w-20 rounded-full object-cover ring-2 ring-line">
                            <div id="avatar-fallback-initial" class="hidden flex h-20 w-20 items-center justify-center rounded-full bg-brand text-2xl font-bold text-brand-ink ring-2 ring-line">
                                {{ $initials }}
                            </div>
                        @else
                            <img id="avatar-preview-img" src="" alt="Avatar" class="hidden h-20 w-20 rounded-full object-cover ring-2 ring-line">
                            <div id="avatar-fallback-initial" class="flex h-20 w-20 items-center justify-center rounded-full bg-brand text-2xl font-bold text-brand-ink ring-2 ring-line">
                                {{ $initials }}
                            </div>
                        @endif
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <label class="btn btn-secondary cursor-pointer !py-1.5 !px-3.5 text-xs sm:text-sm font-semibold inline-flex items-center gap-1.5" for="avatar">
                                <x-icon name="camera" class="h-4 w-4 text-brand" />
                                <span>Pilih Foto</span>
                                <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/webp" class="sr-only" onchange="onAvatarFileChange(event)">
                            </label>

                            <button type="button"
                                    id="btn-remove-avatar"
                                    onclick="removeAvatarPhoto()"
                                    class="btn btn-ghost !py-1.5 !px-3 text-xs sm:text-sm text-danger hover:bg-danger/10 transition-colors {{ $user->avatarUrl() ? '' : 'hidden' }}">
                                <x-icon name="trash" class="h-3.5 w-3.5" />
                                <span>Hapus Foto</span>
                            </button>
                        </div>
                        <input type="hidden" id="remove-avatar-input" name="remove_avatar" value="0">
                        <p class="text-xs text-muted">Format: JPG, PNG, atau WebP. Maksimal 2MB. Foto dapat diposisikan &amp; dipotong sebelum diterapkan.</p>
                        @error('avatar')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Informasi Dasar --}}
            <div class="card p-6 space-y-4">
                <h2 class="text-base font-semibold text-ink">Informasi Akun</h2>

                <div>
                    <label for="name" class="label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="input mt-1 w-full" autocomplete="name" placeholder="Nama lengkap Anda">
                    @error('name')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="label">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="input mt-1 w-full" autocomplete="email" placeholder="email@domain.com">
                    @error('email')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="label">Nomor WhatsApp</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="input mt-1 w-full" autocomplete="tel" placeholder="08xxxxxxxxxx">
                    <p class="mt-1 text-xs text-muted">Nomor aktif untuk pengiriman notifikasi booking dan pemulihan akun.</p>
                    @error('phone')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Keamanan / Ganti Password --}}
            <div class="card p-6 space-y-4 border-line">
                <h2 class="flex items-center gap-2 text-base font-semibold text-ink">
                    <x-icon name="lock" class="h-4 w-4 text-brand" />
                    <span>Ubah Kata Sandi</span>
                </h2>
                <p class="text-xs text-muted">Kosongkan kolom ini jika Anda tidak ingin mengubah kata sandi.</p>

                <div>
                    <label for="current_password" class="label">Kata Sandi Saat Ini</label>
                    <input type="password" id="current_password" name="current_password"
                           class="input mt-1 w-full" autocomplete="current-password" placeholder="Masukkan kata sandi lama">
                    @error('current_password')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="label">Kata Sandi Baru</label>
                        <input type="password" id="password" name="password"
                               class="input mt-1 w-full" autocomplete="new-password" placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="label">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="input mt-1 w-full" autocomplete="new-password" placeholder="Ulangi kata sandi baru">
                        @error('password_confirmation')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Preferensi --}}
            <div class="card p-6 space-y-4">
                <h2 class="text-base font-semibold text-ink">Preferensi</h2>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-sm text-ink">Mode Gelap</p>
                        <p class="text-xs text-muted">Sesuaikan kenyamanan tampilan visual</p>
                    </div>
                    <x-theme-toggle />
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ url('/') }}" class="btn btn-secondary">
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn btn-primary inline-flex items-center gap-1.5 shadow-xs">
                    <x-icon name="check" class="h-4 w-4" />
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    @endif
</div>

<x-avatar-cropper />

<script>
    function onAvatarFileChange(event) {
        const file = event.target.files?.[0];
        if (!file) return;

        if (file.size > 2 * 1024 * 1024) {
            window.notify ? window.notify('error', 'Ukuran file foto maksimal adalah 2MB.') : alert('Ukuran file foto maksimal adalah 2MB.');
            event.target.value = '';
            return;
        }

        if (window.AvatarCropper) {
            window.AvatarCropper.open(
                file,
                function (croppedFile, previewUrl) {
                    try {
                        const dt = new DataTransfer();
                        dt.items.add(croppedFile);
                        event.target.files = dt.files;
                    } catch (err) {
                        console.warn('DataTransfer fallback', err);
                    }

                    const img = document.getElementById('avatar-preview-img');
                    const fallback = document.getElementById('avatar-fallback-initial');
                    const btnRemove = document.getElementById('btn-remove-avatar');
                    const removeInput = document.getElementById('remove-avatar-input');

                    if (img) {
                        img.src = previewUrl;
                        img.classList.remove('hidden');
                    }
                    if (fallback) {
                        fallback.classList.add('hidden');
                    }
                    if (btnRemove) {
                        btnRemove.classList.remove('hidden');
                    }
                    if (removeInput) {
                        removeInput.value = '0';
                    }
                },
                function () {
                    event.target.value = '';
                }
            );
        }
    }

    function removeAvatarPhoto() {
        const img = document.getElementById('avatar-preview-img');
        const fallback = document.getElementById('avatar-fallback-initial');
        const fileInput = document.getElementById('avatar');
        const removeInput = document.getElementById('remove-avatar-input');
        const btnRemove = document.getElementById('btn-remove-avatar');

        if (fileInput) fileInput.value = '';
        if (removeInput) removeInput.value = '1';
        if (img) {
            img.src = '';
            img.classList.add('hidden');
        }
        if (fallback) {
            fallback.classList.remove('hidden');
        }
        if (btnRemove) {
            btnRemove.classList.add('hidden');
        }
    }
</script>
@endsection
