@props([
    'values' => [],      // deret angka
    'labels' => [],      // label sumbu X (sejajar dengan $values); hanya sebagian yang ditampilkan
    'formatter' => null, // closure untuk teks tooltip, mis. fn ($v) => 'Rp '.number_format($v)
    'color' => 'chart-1', // nama token warna: chart-1..6, brand, success, dst.
    'height' => 'h-56',
])

{{--
    Grafik area/garis murni SVG (tanpa library). Warna mengikuti token sehingga otomatis ikut mode gelap.
    Pakai: <x-chart.area :values="$series" :labels="$labels" color="brand" />
--}}
@php
    $n = count($values);
    $w = 600;
    $h = 200;
    $padTop = 12;
    $padBottom = 6;
    $max = $n ? max(max($values), 1) : 1;
    $max = $max * 1.12;

    $points = [];
    foreach ($values as $i => $v) {
        $x = $n > 1 ? ($i / ($n - 1)) * $w : $w / 2;
        $y = $padTop + ($h - $padTop - $padBottom) * (1 - ($v / $max));
        $points[] = [round($x, 2), round($y, 2)];
    }

    // Kurva halus (Catmull-Rom -> Bezier)
    $line = '';
    if ($n > 0) {
        $line = 'M'.$points[0][0].','.$points[0][1];
        for ($i = 0; $i < $n - 1; $i++) {
            $p0 = $points[max($i - 1, 0)];
            $p1 = $points[$i];
            $p2 = $points[$i + 1];
            $p3 = $points[min($i + 2, $n - 1)];
            $c1x = $p1[0] + ($p2[0] - $p0[0]) / 6;
            $c1y = $p1[1] + ($p2[1] - $p0[1]) / 6;
            $c2x = $p2[0] - ($p3[0] - $p1[0]) / 6;
            $c2y = $p2[1] - ($p3[1] - $p1[1]) / 6;
            $line .= ' C'.round($c1x, 2).','.round($c1y, 2).' '.round($c2x, 2).','.round($c2y, 2).' '.$p2[0].','.$p2[1];
        }
    }
    $area = $n ? $line.' L'.$points[$n - 1][0].','.$h.' L'.$points[0][0].','.$h.' Z' : '';

    $uid = 'g'.substr(md5(json_encode($values).$color), 0, 8);
    $ticks = $n > 1 ? array_unique([0, (int) round(($n - 1) * 0.25), (int) round(($n - 1) * 0.5), (int) round(($n - 1) * 0.75), $n - 1]) : [0];
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }}>
    <div class="relative {{ $height }}">
        <svg viewBox="0 0 {{ $w }} {{ $h }}" preserveAspectRatio="none" class="h-full w-full overflow-visible" role="img" aria-label="Grafik tren">
            <defs>
                <linearGradient id="{{ $uid }}" x1="0" x2="0" y1="0" y2="1">
                    <stop offset="0%" stop-color="rgb(var(--c-{{ $color }}))" stop-opacity="0.28" />
                    <stop offset="100%" stop-color="rgb(var(--c-{{ $color }}))" stop-opacity="0" />
                </linearGradient>
            </defs>

            @foreach ([0.2, 0.4, 0.6, 0.8] as $g)
                <line x1="0" x2="{{ $w }}" y1="{{ $padTop + ($h - $padTop - $padBottom) * $g }}" y2="{{ $padTop + ($h - $padTop - $padBottom) * $g }}"
                      class="stroke-line" stroke-width="1" stroke-dasharray="3 5" vector-effect="non-scaling-stroke" />
            @endforeach

            @if ($n)
                <path d="{{ $area }}" fill="url(#{{ $uid }})" class="animate-fade-in" />
                <path d="{{ $line }}" fill="none" stroke="rgb(var(--c-{{ $color }}))" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"
                      vector-effect="non-scaling-stroke" class="chart-line" style="--len: 1400" />
            @endif
        </svg>

        {{-- Titik interaktif (HTML agar tidak ikut melar oleh preserveAspectRatio) --}}
        @if ($n)
            <div class="pointer-events-none absolute inset-0">
                @foreach ($points as $i => $p)
                    @php
                        $tip = ($labels[$i] ?? '').' — '.($formatter ? $formatter($values[$i]) : $values[$i]);
                    @endphp
                    <span class="group pointer-events-auto absolute -translate-x-1/2 -translate-y-1/2"
                          style="left: {{ $p[0] / $w * 100 }}%; top: {{ $p[1] / $h * 100 }}%" title="{{ $tip }}">
                        <span class="block h-3 w-3 rounded-full border-2 border-surface opacity-0 transition-opacity duration-fast group-hover:opacity-100"
                              style="background: rgb(var(--c-{{ $color }}))"></span>
                    </span>
                @endforeach
            </div>
        @endif
    </div>

    @if (count($labels))
        <div class="relative mt-2 h-4 text-[11px] text-muted">
            @foreach ($ticks as $t)
                <span class="absolute -translate-x-1/2 whitespace-nowrap {{ $t === 0 ? '!translate-x-0' : '' }} {{ $t === $n - 1 && $n > 1 ? '!-translate-x-full' : '' }}"
                      style="left: {{ $n > 1 ? ($t / ($n - 1)) * 100 : 50 }}%">{{ $labels[$t] ?? '' }}</span>
            @endforeach
        </div>
    @endif
</div>
