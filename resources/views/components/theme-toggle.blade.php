{{-- Tombol ganti tema terang/gelap (ditangani resources/js/modules/theme.js) --}}
<button type="button" data-theme-toggle
        {{ $attributes->merge(['class' => 'btn btn-ghost btn-icon']) }}
        aria-label="Ganti tema terang/gelap" title="Ganti tema">
    <x-icon name="moon" class="h-[18px] w-[18px] dark:hidden" />
    <x-icon name="sun" class="hidden h-[18px] w-[18px] dark:block" />
</button>
