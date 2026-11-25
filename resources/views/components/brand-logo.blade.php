@props(['size' => 'h-9 w-9', 'text' => true, 'sub' => null])

{{-- Logo VenYou (public/images/venyou-mark.png = logo resmi yang sudah di-crop tanpa margin). Pakai <x-brand-logo /> di navbar, sidebar, dan guest. --}}
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <img src="{{ asset('images/venyou-mark.png') }}" width="64" height="64"
         alt="VenYou Logo"
         class="{{ $size }} shrink-0 rounded-xl shadow-soft ring-1 ring-line">
    @if ($text)
        <span class="sidebar-label leading-tight">
            <span class="block text-base font-bold tracking-tight text-ink">Ven<span class="text-brand">You</span></span>
            @if ($sub)
                <span class="hidden sm:block text-[10px] font-semibold uppercase tracking-wider text-subtle">{{ $sub }}</span>
            @endif
        </span>
    @endif
</span>
