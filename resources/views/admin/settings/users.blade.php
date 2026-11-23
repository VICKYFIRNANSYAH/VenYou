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
                                <td>
                                    @if (!empty($u['id']) && auth()->id() !== $u['id'])
                                        <form method="POST" action="{{ route('admin.settings.users.role', $u['id']) }}" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" onchange="this.form.submit()" class="rounded-lg border border-line bg-surface px-2.5 py-1 text-xs font-semibold text-ink focus:border-brand focus:outline-none transition-colors cursor-pointer">
                                                <option value="{{ \App\Models\User::ROLE_CUSTOMER }}" @selected(($u['raw_role'] ?? '') === \App\Models\User::ROLE_CUSTOMER)>Customer</option>
                                                <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(($u['raw_role'] ?? '') === \App\Models\User::ROLE_ADMIN)>Admin</option>
                                            </select>
                                        </form>
                                    @else
                                        <div class="inline-flex items-center gap-2">
                                            <span class="badge {{ $u['role'] === 'Admin' ? 'badge-brand' : 'badge-neutral' }}">{{ $u['role'] }}</span>
                                            @if (!empty($u['id']) && auth()->id() === $u['id'])
                                                <span class="text-[11px] font-medium text-muted">(Anda)</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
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
