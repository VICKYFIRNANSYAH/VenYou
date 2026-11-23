@extends('layouts.admin')

@section('title', 'Pengaturan · Pengguna')

@section('content')
    <x-admin.page-header title="Pengaturan" subtitle="Kelola profil akun, pengguna panel admin, serta peran dan hak akses.">
        <button type="button" class="btn btn-primary" disabled title="Segera hadir"><x-icon name="plus" class="h-4 w-4" />Undang Pengguna</button>
    </x-admin.page-header>
    @include('admin.settings._tabs')

    @if (count($rows))
        <div class="card animate-fade-up overflow-hidden">
            <x-admin.toolbar target="#tabel-pengguna" placeholder="Cari nama atau email..." :statuses="['active' => 'Aktif', 'inactive' => 'Nonaktif']" />

            <div class="overflow-x-auto">
                <table id="tabel-pengguna" class="data-table">
                    <thead>
                        <tr><th>Pengguna</th><th>Peran</th><th>Terakhir aktif</th><th>Status</th><th class="w-10"></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $u)
                            <tr data-status="{{ $u['status'] }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand/10 text-xs font-bold text-brand">{{ mb_strtoupper(mb_substr($u['name'], 0, 1)) }}</span>
                                        <div class="whitespace-nowrap">
                                            <p class="font-semibold text-ink">{{ $u['name'] }}</p>
                                            <p class="text-xs text-muted">{{ $u['email'] }} @if (!empty($u['phone']) && $u['phone'] !== '-') &bull; {{ $u['phone'] }} @endif</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge {{ $u['role'] === 'Admin' ? 'badge-brand' : 'badge-neutral' }}">{{ $u['role'] }}</span></td>
                                <td class="whitespace-nowrap text-muted">{{ $u['last'] }}</td>
                                <td><x-admin.status :value="$u['status']" /></td>
                                <td><button type="button" class="btn btn-ghost btn-icon btn-sm" aria-label="Aksi"><x-icon name="dots" class="h-4 w-4" /></button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.empty-state data-table-empty="#tabel-pengguna" class="hidden" icon="search" title="Tidak ada hasil" text="Coba kata kunci atau filter status yang lain." />
        </div>
    @else
        <div class="card animate-fade-up">
            <x-admin.empty-state icon="users" title="Belum ada pengguna panel"
                                 text="Admin dan staf yang diberi akses ke panel ini akan terdaftar di sini setelah modul Auth &amp; Role (Orang 1) tersedia." />
        </div>
    @endif
@endsection
