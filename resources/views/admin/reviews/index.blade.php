@extends('layouts.admin')

@section('title', 'Ulasan')

@section('content')
    <x-admin.page-header title="Ulasan" subtitle="Moderasi ulasan pemain. Ulasan yang disembunyikan tidak tampil publik dan tidak dihitung ke rating venue." />

    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="card p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Total Ulasan</p>
            <p class="mt-1 font-display text-2xl font-bold text-ink">{{ $totalCount }}</p>
        </div>
        <div class="card p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Rata-rata Rating</p>
            <p class="mt-1 font-display text-2xl font-bold text-ink">{{ number_format($average, 1) }} <span class="text-status-checked">&#9733;</span></p>
        </div>
        <div class="card p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Disembunyikan</p>
            <p class="mt-1 font-display text-2xl font-bold text-warning">{{ $hiddenCount }}</p>
        </div>
    </div>

    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[12rem] flex-1">
            <label for="q" class="text-xs font-semibold text-muted">Cari</label>
            <input id="q" name="q" value="{{ request('q') }}" class="input mt-1 w-full" placeholder="Nama, venue, atau isi ulasan">
        </div>
        <div>
            <label for="rating" class="text-xs font-semibold text-muted">Rating</label>
            <select id="rating" name="rating" class="input mt-1">
                <option value="">Semua</option>
                @foreach ([5, 4, 3, 2, 1] as $n)
                    <option value="{{ $n }}" @selected((string) request('rating') === (string) $n)>{{ $n }} bintang</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="text-xs font-semibold text-muted">Status</label>
            <select id="status" name="status" class="input mt-1">
                <option value="">Semua</option>
                <option value="visible" @selected(request('status') === 'visible')>Tampil</option>
                <option value="hidden" @selected(request('status') === 'hidden')>Disembunyikan</option>
            </select>
        </div>
        <button class="btn btn-primary">Terapkan</button>
        @if (request()->hasAny(['q', 'rating', 'status']))
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    @if ($reviews->isEmpty())
        <div class="card"><x-admin.empty-state icon="inbox" title="Belum ada ulasan" text="Ulasan dari pemain yang selesai bermain akan muncul di sini." /></div>
    @else
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>TANGGAL</th>
                            <th>PEMAIN</th>
                            <th>VENUE</th>
                            <th>RATING</th>
                            <th>ULASAN</th>
                            <th>STATUS</th>
                            <th class="w-40 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reviews as $review)
                            <tr class="{{ $review->is_visible ? '' : 'opacity-60' }}">
                                <td class="whitespace-nowrap text-xs text-muted">{{ $review->created_at->format('d M Y, H:i') }}</td>
                                <td>
                                    <p class="font-semibold text-ink">{{ $review->reviewer_name }}</p>
                                    <p class="text-[11px] text-muted">{{ $review->isVerified() ? 'Terverifikasi booking' : 'Tanpa booking' }}</p>
                                </td>
                                <td class="text-sm">{{ $review->venue?->name }}</td>
                                <td class="whitespace-nowrap text-status-checked" aria-label="{{ $review->rating }} dari 5">{{ str_repeat('★', $review->rating) }}<span class="text-line">{{ str_repeat('★', 5 - $review->rating) }}</span></td>
                                <td class="max-w-sm text-sm text-muted"><p class="line-clamp-3">{{ $review->comment }}</p></td>
                                <td>
                                    <span class="badge {{ $review->is_visible ? 'badge-success' : 'badge-neutral' }}">{{ $review->is_visible ? 'Tampil' : 'Disembunyikan' }}</span>
                                </td>
                                <td>
                                    @if (auth()->user()?->hasPermission('review-moderate'))
                                        <div class="flex items-center justify-center gap-1.5">
                                            <form method="POST" action="{{ route('admin.reviews.visibility', $review) }}">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-secondary !px-2.5 !py-1 !text-xs">{{ $review->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-secondary !px-2.5 !py-1 !text-xs text-danger" data-confirm="Hapus ulasan ini secara permanen?" data-confirm-title="Hapus Ulasan">Hapus</button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($reviews->hasPages())
                <div class="border-t border-line p-4">{{ $reviews->links() }}</div>
            @endif
        </div>
    @endif
@endsection
