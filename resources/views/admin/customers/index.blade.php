@extends('layouts.admin')

@section('title', 'Customer')

@section('content')
    @php use App\Support\Format; @endphp

    <x-admin.page-header title="Customer" subtitle="Daftar pelanggan, riwayat reservasi, dan total transaksi mereka.">
        <a href="{{ route('admin.customers.export') }}" class="btn btn-secondary inline-flex items-center gap-1.5" title="Ekspor data pelanggan ke Excel (.xlsx)">
            <x-icon name="download" class="h-4 w-4 text-success" />
            <span>Ekspor XLSX</span>
        </a>
    </x-admin.page-header>

    @if ($isDemo)
        <div class="mb-6 flex items-start gap-3 rounded-card border border-brand/25 bg-brand-soft px-4 py-3 text-sm" role="status">
            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-brand" />
            <p class="text-muted"><span class="font-semibold text-ink">Pratinjau data contoh.</span> Nama dan angka fiktif; data asli diambil dari tabel pengguna.</p>
        </div>
    @endif

    @if (count($rows))
        <div class="card animate-fade-up overflow-hidden">
            <x-admin.toolbar target="#tabel-customer" placeholder="Cari nama atau email..." :statuses="['active' => 'Aktif', 'inactive' => 'Nonaktif']" />

            <div class="overflow-x-auto">
                <table id="tabel-customer" class="data-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th class="text-right">Reservasi</th>
                            <th class="text-right">Total Belanja</th>
                            <th>Bergabung</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $c)
                            <tr data-status="{{ $c['status'] }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand/10 text-xs font-bold text-brand">{{ collect(explode(' ', $c['name']))->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') }}</span>
                                        <span class="whitespace-nowrap font-semibold text-ink">{{ $c['name'] }}</span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap text-xs text-muted font-mono">{{ $c['email'] ?? '-' }}</td>
                                <td class="whitespace-nowrap text-xs text-muted font-mono">{{ (!empty($c['phone']) && $c['phone'] !== '-') ? $c['phone'] : '-' }}</td>
                                <td class="tabular text-right font-semibold text-ink">{{ Format::number($c['bookings']) }}</td>
                                <td class="tabular whitespace-nowrap text-right font-semibold text-ink">{{ Format::rupiah($c['spent']) }}</td>
                                <td class="whitespace-nowrap text-muted">{{ $c['joined'] }}</td>
                                <td><x-admin.status :value="$c['status']" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.empty-state data-table-empty="#tabel-customer" class="hidden" icon="search" title="Tidak ada hasil" text="Coba kata kunci atau filter status yang lain." />
            <x-admin.pagination :paginator="$paginator ?? null" />
        </div>
    @else
        <div class="card animate-fade-up">
            <x-admin.empty-state icon="users" title="Belum ada customer" text="Pelanggan yang mendaftar akan muncul di sini beserta riwayat reservasinya." />
        </div>
    @endif
@endsection
