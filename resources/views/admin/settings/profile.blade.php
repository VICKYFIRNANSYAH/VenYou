@extends('layouts.admin')

@section('title', 'Pengaturan · Profil')

@section('content')
    <x-admin.page-header title="Pengaturan" subtitle="Kelola profil akun, pengguna panel admin, serta peran dan hak akses." />
    @include('admin.settings._tabs')

    @php
        $user = auth()->user();
        $name = $user?->name ?? 'Administrator';
        $email = $user?->email ?? 'admin@venyou.test';
        $phone = $user?->phone ?? '';
        $role = $user?->role ?? 'admin';
    @endphp

    <div class="grid gap-6 lg:grid-cols-12">
        <section class="card animate-fade-up lg:col-span-8">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Informasi Profil</h3>
                    <p class="card-subtitle">Data ini tampil di panel admin dan riwayat aktivitas</p>
                </div>
            </div>

            <form action="{{ route('admin.settings.profile.update') }}" method="POST" class="space-y-5 p-5">
                @csrf
                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-brand text-xl font-bold text-brand-ink">
                        {{ mb_strtoupper(mb_substr($name, 0, 1)) }}
                    </span>
                    <div>
                        <p class="font-bold text-ink">{{ $name }}</p>
                        <p class="text-xs text-muted">Akun resmi Administrator VenYou</p>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">Nama lengkap</label>
                        <input id="name" name="name" type="text" class="input w-full @error('name') !border-danger @enderror" value="{{ old('name', $name) }}" required>
                        @error('name')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="email">Alamat Email</label>
                        <input id="email" name="email" type="email" class="input w-full @error('email') !border-danger @enderror" value="{{ old('email', $email) }}" required>
                        @error('email')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="phone">Nomor Telepon / WhatsApp</label>
                        <input id="phone" name="phone" type="text" class="input w-full @error('phone') !border-danger @enderror" value="{{ old('phone', $phone) }}" placeholder="08xxxxxxxxxx">
                        @error('phone')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="peran">Peran</label>
                        <input id="peran" class="input w-full bg-canvas/70 cursor-not-allowed text-muted" value="{{ ucfirst($role) }}" readonly disabled>
                    </div>
                </div>

                <div class="border-t border-line pt-5">
                    <h4 class="text-sm font-bold text-ink">Ganti Kata Sandi (Opsional)</h4>
                    <p class="mt-0.5 text-xs text-muted">Kosongkan jika tidak ingin mengubah kata sandi akun.</p>

                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="label" for="password">Kata Sandi Baru</label>
                            <input id="password" name="password" type="password" placeholder="Minimal 8 karakter" class="input w-full @error('password') !border-danger @enderror" autocomplete="new-password">
                            @error('password')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label" for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi kata sandi baru" class="input w-full" autocomplete="new-password">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 border-t border-line pt-5">
                    <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                </div>
            </form>
        </section>

        <aside class="space-y-6 lg:col-span-4">
            <section class="card animate-fade-up p-5" style="animation-delay: 80ms">
                <h3 class="card-title">Tampilan</h3>
                <p class="card-subtitle">Pilih mode terang atau gelap</p>
                <div class="mt-4 flex items-center justify-between rounded-lg border border-line bg-canvas px-4 py-3">
                    <span class="text-sm font-medium text-ink">Mode gelap</span>
                    <x-theme-toggle class="!border !border-line !bg-surface" />
                </div>
                <p class="hint">Pilihan disimpan di browser ini dan mengikuti preferensi perangkat jika belum diubah.</p>
            </section>

            <section class="card animate-fade-up p-5" style="animation-delay: 140ms">
                <h3 class="card-title">Keamanan</h3>
                <p class="card-subtitle">Informasi autentikasi panel</p>
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 text-ink">
                            <x-icon name="shield" class="h-4 w-4 text-brand" />
                            <span>Status Akun</span>
                        </span>
                        <span class="badge badge-brand">Terverifikasi</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 text-ink">
                            <x-icon name="lock" class="h-4 w-4 text-muted" />
                            <span>Enkripsi Sandi</span>
                        </span>
                        <span class="text-xs font-semibold text-muted">Bcrypt (12 rounds)</span>
                    </li>
                </ul>
            </section>
        </aside>
    </div>
@endsection
