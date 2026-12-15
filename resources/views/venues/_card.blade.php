{{--
    Kartu venue (grid katalog). Menerima $venue (App\Models\Venue) dengan atribut `availability`
    dari VenueCatalogService, serta $activeFilters.
--}}
@php
    use App\Support\Format;

    $availability = $venue->availability;
    $free = $availability['courts_free'];
    $duration = $activeFilters['duration'];
    $startHour = (int) substr($activeFilters['start_hour'], 0, 2);
    $showUrl = route('venues.show', ['venue' => $venue->slug, 'date' => $activeFilters['date'], 'start_hour' => Format::hour($startHour), 'duration' => $duration]).'#jadwal';
@endphp

<article class="card group flex flex-col overflow-hidden transition-colors duration-base hover:border-ink/30 reveal-on-scroll">
    <a href="{{ $showUrl }}" class="block h-36 shrink-0 overflow-hidden bg-line" aria-label="Lihat jadwal {{ $venue->name }}">
        <img src="{{ $venue->thumb_url }}" alt="{{ $venue->name }}" loading="lazy" decoding="async" width="640" height="480"
             class="h-full w-full object-cover transition-transform duration-slow ease-smooth group-hover:scale-[1.03]">
    </a>

    <div class="flex flex-1 flex-col p-3.5">
        <div class="flex items-start justify-between gap-3">
            <h3 class="text-sm font-bold leading-snug tracking-tight text-ink">
                <a href="{{ $showUrl }}" class="hover:text-brand">{{ $venue->name }}</a>
            </h3>
            <span class="shrink-0 text-sm font-semibold text-ink">
                @if (! $venue->isBookable())
                    <span class="badge badge-warning">Belum mitra</span>
                @elseif ($venue->reviews_count > 0)
                    <span class="text-status-checked">&#9733;</span> {{ number_format($venue->rating, 1) }}
                    <span class="text-xs font-normal text-muted">({{ $venue->reviews_count }})</span>
                @else
                    <span class="badge badge-brand">Baru</span>
                @endif
            </span>
        </div>
        <p class="mt-1 text-xs text-muted">{{ $venue->sport_label }} &middot; {{ $venue->area }}, {{ $venue->city }}@if ($venue->distance_km !== null) &middot; <span class="font-semibold text-ink">{{ number_format($venue->distance_km, 1, ',', '.') }} km</span>@endif</p>
        @if (! empty($venue->facilities))
            <p class="mt-1 truncate text-xs text-muted">{{ implode(', ', array_slice($venue->facilities, 0, 3)) }}@if (count($venue->facilities) > 3) +{{ count($venue->facilities) - 3 }}@endif</p>
        @endif

        {{-- Hanya diberi tahu kalau jam yang dipilih sudah penuh --}}
        @if ($venue->isBookable() && $free === 0)
            <div class="my-3">
                <span class="badge badge-danger">
                    <x-icon name="alert" class="h-3.5 w-3.5" />
                    Penuh {{ Format::hour($startHour) }}&ndash;{{ Format::hour($startHour + $duration) }}
                </span>
                @if (count($availability['free_hours']) > 0)
                    <p class="mt-1.5 text-[11px] text-muted">Jam lain kosong: {{ collect($availability['free_hours'])->take(4)->map(fn ($h) => Format::hour($h))->implode(', ') }}</p>
                @endif
            </div>
        @endif

        <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-line pt-3">
            @if ($venue->isBookable())
                <div>
                    <p class="font-display text-base font-bold tracking-tight text-ink tabular">
                        {{ Format::rupiah($venue->price_start) }}<span class="text-xs font-medium text-muted"> /jam</span>
                    </p>
                    @if ($duration > 1)
                        <p class="text-[11px] font-semibold text-ink">Total {{ $duration }} jam: {{ Format::rupiah($venue->price_start * $duration) }}</p>
                    @endif
                </div>
                <a href="{{ $showUrl }}" class="btn btn-secondary btn-sm shrink-0">Lihat jadwal</a>
            @else
                <p class="text-xs text-muted">Info lokasi saja</p>
                <a href="{{ $showUrl }}" class="btn btn-secondary btn-sm shrink-0">Lihat lokasi</a>
            @endif
        </div>
    </div>
</article>
