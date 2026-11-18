@extends('layouts.admin')

@section('title', 'Pengaturan · Profil')

@section('content')
    <x-admin.page-header title="Pengaturan" subtitle="Kelola profil akun, pengguna panel admin, serta peran dan hak akses." />
    @include('admin.settings._tabs')

    @php
        $user = auth()->user();
        $name = $user?->name ?? 'Administrator';
        $email = $user?->email ?? 'admin@venyou.test';
    @endphp

    <div class="grid gap-6 lg:grid-cols-12">
        <section class="card animate-fade-up lg:col-span-8">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Informasi Profil</h3>
                    <p class="card-subtitle">Data ini tampil di panel admin dan Activity Log</p>
                </div>
            </div>

            <form class="space-y-5 p-5" onsubmit="return false">
                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-brand text-xl font-bold text-brand-ink">{{ mb_strtoupper(mb_substr($name, 0, 1)) }}</span>
                    <div>
                        <button type="button" class="btn btn-secondary btn-sm" disabled><x-icon name="image" class="h-4 w-4" />Ganti foto</button>
                        <p class="hint">JPG atau PNG, maksimal 2 MB.</p>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label class="label" for="nama">Nama lengkap</label><input id="nama" class="input" value="{{ $name }}" disabled></div>
                    <div><label class="label" for="email">Email</label><input id="email" type="email" class="input" value="{{ $email }}" disabled></div>
                    <div><label class="label" for="telp">Nomor telepon</label><input id="telp" class="input" placeholder="08xx-xxxx-xxxx" disabled></div>
                    <div><label class="label" for="peran">Peran</label><input id="peran" class="input" value="Admin" disabled></div>
                </div>

                <div class="flex justify-end gap-2 border-t border-line pt-5">
                    <button type="button" class="btn btn-secondary" disabled>Batal</button>
                    <button type="submit" class="btn btn-primary" disabled>Simpan perubahan</button>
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
                <p class="hint">Pilihan disimpan di browser ini dan mengikuti pengaturan perangkat jika belum diubah.</p>
            </section>

            <section class="card animate-fade-up p-5" style="animation-delay: 140ms">
                <h3 class="card-title">Keamanan</h3>
                <p class="card-subtitle">Lindungi akses akun admin</p>
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex items-center justify-between"><span class="inline-flex items-center gap-2 text-ink"><x-icon name="lock" class="h-4 w-4 text-muted" />Kata sandi</span><span class="badge badge-neutral">Segera</span></li>
                    <li class="flex items-center justify-between"><span class="inline-flex items-center gap-2 text-ink"><x-icon name="shield" class="h-4 w-4 text-muted" />Verifikasi 2 langkah</span><span class="badge badge-neutral">Segera</span></li>
                </ul>
            </section>
        </aside>
    </div>
@endsection
