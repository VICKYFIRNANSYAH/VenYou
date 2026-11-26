{{--
    Kartu venue (grid katalog). Menerima $venue (App\Models\Venue) dengan atribut `availability`
    dari VenueCatalogService, serta $activeFilters.
--}}
@php
    use App\Support\Format;

    $availability = $venue->availability;
    $free = $availability['courts_free'];
    $total = $availability['courts_total'];
    $duration = $activeFilters['duration'];
    $startHour = (int) substr($activeFilters['start_hour'], 0, 2);
    $showUrl = route('venues.show', ['venue' => $venue->slug, 'date' => $activeFilters['date'], 'start_hour' => Format::hour($startHour), 'duration' => $duration]).'#jadwal';
@endphp

<article class="card flex flex-col overflow-hidden transition duration-base ease-smooth hover:border-brand/40 hover:shadow-float reveal-on-scroll">
    <a href="{{ $showUrl }}" class="relative block h-44 shrink-0 overflow-hidden bg-line" aria-label="Lihat jadwal {{ $venue->name }}">
        <img src="{{ $venue->image_url }}" alt="{{ $venue->name }}" loading="lazy"
             class="absolute inset-0 h-full w-full object-cover transition-transform duration-slow ease-smooth hover:scale-105">
        <div class="absolute inset-0 bg-linear-to-t from-brand-950/55 via-transparent to-brand-950/10"></div>

        <span class="absolute left-3 top-3 rounded-full bg-brand px-3 py-1 text-xs font-bold text-brand-ink shadow-xs">{{ $venue->sport_label }}</span>
        <span class="absolute right-3 top-3 rounded-full bg-surface/95 px-2.5 py-1 text-xs font-bold text-ink shadow-xs backdrop-blur">
            <span class="text-status-checked">&#9733;</span> {{ number_format($venue->rating, 1) }}
            <span class="font-normal text-muted">({{ $venue->reviews_count }})</span>
        </span>
    </a>

    <div class="flex flex-1 flex-col p-4">
        <p class="flex items-center gap-1.5 text-xs text-muted">
            <x-icon name="pin" class="h-3.5 w-3.5 shrink-0 text-brand" />
            <span class="truncate">{{ $venue->area }}, {{ $venue->city }}</span>
        </p>

        <h3 class="mt-1 text-base font-bold leading-snug tracking-tight text-ink">
            <a href="{{ $showUrl }}" class="hover:text-brand">{{ $venue->name }}</a>
        </h3>

        <ul class="mt-2.5 flex flex-wrap gap-1.5" aria-label="Fasilitas">
            @foreach (array_slice($venue->facilities ?? [], 0, 3) as $facility)
                <li class="rounded-md border border-line bg-canvas px-2 py-0.5 text-[11px] font-medium text-ink">{{ $facility }}</li>
            @endforeach
            @if (count($venue->facilities ?? []) > 3)
                <li class="rounded-md border border-line bg-canvas px-2 py-0.5 text-[11px] text-muted">+{{ count($venue->facilities ?? []) - 3 }}</li>
            @endif
        </ul>

        {{-- Ketersediaan nyata untuk tanggal, jam, dan durasi yang dipilih --}}
        <div class="mt-3">
            @if ($free > 0)
                <span class="badge badge-success">
                    <x-icon name="check-circle" class="h-3.5 w-3.5" />
                    {{ $free }}/{{ $total }} lapangan kosong &middot; {{ Format::hour($startHour) }}&ndash;{{ Format::hour($startHour + $duration) }}
                </span>
            @else
                <span class="badge badge-danger">
                    <x-icon name="alert" class="h-3.5 w-3.5" />
                    Penuh {{ Format::hour($startHour) }}&ndash;{{ Format::hour($startHour + $duration) }}
                </span>
                @if (count($availability['free_hours']) > 0)
                    <p class="mt-1.5 text-[11px] text-muted">Jam lain kosong: {{ collect($availability['free_hours'])->take(4)->map(fn ($h) => Format::hour($h))->implode(', ') }}</p>
                @endif
            @endif
        </div>

        <div class="mt-auto flex items-end justify-between gap-3 pt-4">
            <div>
                <p class="text-[11px] text-muted">Mulai dari</p>
                <p class="font-display text-xl font-bold tracking-tight text-brand tabular">
                    {{ Format::rupiah($venue->price_start) }}<span class="text-xs font-medium text-muted"> /jam</span>
                </p>
                @if ($duration > 1)
                    <p class="text-[11px] font-semibold text-ink">Total {{ $duration }} jam: {{ Format::rupiah($venue->price_start * $duration) }}</p>
                @endif
            </div>
            <a href="{{ $showUrl }}" class="btn btn-primary shrink-0">Lihat Jadwal</a>
        </div>
    </div>
</article>
