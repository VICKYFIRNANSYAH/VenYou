@extends('layouts.admin')

@section('title', 'Pengaturan · Peran & Akses')

@section('content')
    @php
        // Rancangan matriks hak akses (statis). Role "customer" & "admin" sesuai CONTRIBUTING.md;
        // "operator" dan "viewer" adalah usulan untuk panel admin dan perlu disepakati tim.
        $roles = ['Admin', 'Operator', 'Viewer', 'Customer'];
        $matrix = [
            'Operasional' => [
                ['Lihat Overview & laporan ringkas', [1, 1, 1, 0]],
                ['Kelola venue & lapangan', [1, 1, 0, 0]],
                ['Kelola reservasi (ubah / batalkan)', [1, 1, 0, 0]],
                ['Buat reservasi & unggah bukti bayar', [1, 0, 0, 1]],
            ],
            'Keuangan' => [
                ['Verifikasi pembayaran', [1, 1, 0, 0]],
                ['Lihat Accounting & ekspor laporan', [1, 0, 1, 0]],
            ],
            'Sistem' => [
                ['Lihat Activity Log', [1, 0, 1, 0]],
                ['Kelola pengguna, peran & akses', [1, 0, 0, 0]],
            ],
        ];
    @endphp

    <x-admin.page-header title="Pengaturan" subtitle="Kelola profil akun, pengguna panel admin, serta peran dan hak akses." />
    @include('admin.settings._tabs')

    <div class="mb-6 flex items-start gap-3 rounded-card border border-brand/25 bg-brand-soft px-4 py-3 text-sm" role="note">
        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-brand" />
        <p class="text-muted"><span class="font-semibold text-ink">Rancangan hak akses.</span> Matriks ini masih usulan (belum dapat diubah) dan akan menjadi acuan middleware peran saat modul Auth &amp; Role selesai.</p>
    </div>

    <div class="card animate-fade-up overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="min-w-[16rem]">Hak akses</th>
                        @foreach ($roles as $role)
                            <th class="text-center">{{ $role }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($matrix as $group => $permissions)
                        <tr class="bg-canvas/60 hover:!bg-canvas/60">
                            <td colspan="{{ count($roles) + 1 }}" class="!py-2 text-[11px] font-semibold uppercase tracking-wider text-subtle">{{ $group }}</td>
                        </tr>
                        @foreach ($permissions as [$label, $grants])
                            <tr>
                                <td class="font-medium text-ink">{{ $label }}</td>
                                @foreach ($grants as $allowed)
                                    <td class="text-center">
                                        @if ($allowed)
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-success/10 text-success" title="Diizinkan"><x-icon name="check-circle" class="h-3.5 w-3.5" /></span>
                                        @else
                                            <span class="text-subtle" title="Tidak diizinkan">&mdash;</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
