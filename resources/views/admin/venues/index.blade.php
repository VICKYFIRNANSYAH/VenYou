@extends('layouts.admin')

@section('title', 'Venue & Lapangan')

@section('content')
    @php use App\Support\Format; @endphp

    <x-admin.page-header title="Venue & Lapangan" subtitle="Kelola lokasi, jenis olahraga, jumlah lapangan, tarif, dan ketersediaan." :crumbs="['Operasional']">
        <a href="{{ route('venues.index') }}" target="_blank" class="btn btn-secondary">
            <x-icon name="external" class="h-4 w-4" />
            <span>Buka Katalog Publik</span>
        </a>
    </x-admin.page-header>

    @if (count($venues))
        <section class="stagger grid gap-5 sm:grid-cols-2 2xl:grid-cols-3" aria-label="Daftar venue">
            @foreach ($venues as $v)
                <article class="card card-hover group overflow-hidden">
                    <div class="relative h-40 overflow-hidden bg-line">
                        <img src="{{ asset($v['image']) }}" alt="{{ $v['name'] }}" loading="lazy"
                             class="h-full w-full object-cover transition-transform duration-slow ease-smooth group-hover:scale-105">
                        <div class="absolute inset-0 bg-linear-to-t from-black/55 via-black/0 to-black/10"></div>
                        <span class="absolute left-3 top-3 rounded-full bg-surface/90 px-2.5 py-1 text-[11px] font-semibold text-ink backdrop-blur">{{ $v['sport'] }}</span>
                        <div class="absolute right-3 top-3 rounded-full bg-surface/90 backdrop-blur"><x-admin.status :value="$v['status']" /></div>
                    </div>

                    <div class="p-5">
                        <h3 class="text-base font-bold tracking-tight text-ink">{{ $v['name'] }}</h3>
                        <p class="mt-1 flex items-center gap-1.5 text-xs text-muted"><x-icon name="pin" class="h-3.5 w-3.5" />{{ $v['area'] }}</p>

                        <dl class="mt-4 grid grid-cols-3 gap-3 border-t border-line pt-4 text-center">
                            <div>
                                <dt class="text-[11px] text-muted">Lapangan</dt>
                                <dd class="tabular mt-0.5 text-sm font-bold text-ink">{{ $v['courts'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] text-muted">Mulai dari</dt>
                                <dd class="tabular mt-0.5 text-sm font-bold text-ink">{{ Format::rupiahCompact($v['price']) }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] text-muted">Okupansi</dt>
                                <dd class="tabular mt-0.5 text-sm font-bold text-ink">{{ $v['occupancy'] }}%</dd>
                            </div>
                        </dl>

                        <div class="mt-4 flex gap-2">
                            @if (! empty($v['slug']))
                                <a href="{{ route('venues.show', $v['slug']) }}" target="_blank" class="btn btn-secondary btn-sm flex-1">
                                    <x-icon name="external" class="h-3.5 w-3.5" />
                                    <span>Lihat di Katalog</span>
                                </a>
                            @else
                                <button type="button" class="btn btn-secondary btn-sm flex-1" disabled>Atur Lapangan</button>
                            @endif
                            <button type="button" class="btn btn-ghost btn-sm btn-icon" disabled aria-label="Lainnya"><x-icon name="dots" class="h-4 w-4" /></button>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    @else
        <div class="card animate-fade-up">
            <x-admin.empty-state icon="building" title="Belum ada venue"
                                 text="Venue dan lapangan yang ditambahkan lewat modul Master Data (Orang 2) akan tampil di sini beserta tarif dan okupansinya." />
        </div>
    @endif
@endsection
