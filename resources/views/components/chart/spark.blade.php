@props([
    'values' => [],
    'color' => 'chart-1',
])

{{-- Sparkline mini untuk kartu statistik. Pakai: <x-chart.spark :values="[3,5,4,8]" color="success" /> --}}
@php
    $n = count($values);
    $w = 100;
    $h = 32;
    $min = $n ? min($values) : 0;
    $max = $n ? max($values) : 1;
    $range = max($max - $min, 1);
    $pts = [];
    foreach ($values as $i => $v) {
        $x = $n > 1 ? ($i / ($n - 1)) * $w : $w / 2;
        $y = 3 + ($h - 6) * (1 - (($v - $min) / $range));
        $pts[] = round($x, 2).','.round($y, 2);
    }
    $line = implode(' ', $pts);
@endphp

<svg viewBox="0 0 {{ $w }} {{ $h }}" preserveAspectRatio="none" {{ $attributes->merge(['class' => 'h-8 w-24']) }} aria-hidden="true">
    @if ($n > 1)
        <polyline points="{{ $line }} {{ $w }},{{ $h }} 0,{{ $h }}" fill="rgb(var(--c-{{ $color }}) / 0.12)" stroke="none" />
        <polyline points="{{ $line }}" fill="none" stroke="rgb(var(--c-{{ $color }}))" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
    @endif
</svg>
