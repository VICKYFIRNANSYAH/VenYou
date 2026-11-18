@props([
    'segments' => [], // [['label' => 'Selesai', 'value' => 42, 'color' => 'status-completed'], ...]
    'center' => null, // teks utama di tengah
    'caption' => null, // teks kecil di bawah teks utama
])

{{-- Grafik donat SVG. Warna memakai nama token (status-completed, chart-2, brand, ...). --}}
@php
    $total = max(array_sum(array_column($segments, 'value')), 0);
    $offset = 25; // mulai dari atas
@endphp

<div {{ $attributes->merge(['class' => 'relative h-40 w-40']) }}>
    <svg viewBox="0 0 36 36" class="h-full w-full -rotate-90" role="img" aria-label="Grafik donat">
        <circle cx="18" cy="18" r="15.9155" fill="none" class="stroke-line" stroke-width="3.4" />
        @if ($total > 0)
            @php $acc = 0; @endphp
            @foreach ($segments as $segment)
                @php
                    $pct = ($segment['value'] / $total) * 100;
                    $gap = count($segments) > 1 && $pct < 100 ? 1.2 : 0;
                    $len = max($pct - $gap, 0);
                @endphp
                <circle cx="18" cy="18" r="15.9155" fill="none" stroke="rgb(var(--c-{{ $segment['color'] }}))" stroke-width="3.4"
                        stroke-linecap="round" stroke-dasharray="{{ round($len, 2) }} {{ round(100 - $len, 2) }}"
                        stroke-dashoffset="{{ round(-$acc, 2) }}" class="animate-fade-in">
                    <title>{{ $segment['label'] }}: {{ $segment['value'] }}</title>
                </circle>
                @php $acc += $pct; @endphp
            @endforeach
        @endif
    </svg>

    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
        @if ($center !== null)
            <span class="text-2xl font-bold tracking-tight text-ink tabular">{{ $center }}</span>
        @endif
        @if ($caption)
            <span class="text-[11px] font-medium text-muted">{{ $caption }}</span>
        @endif
    </div>
</div>
