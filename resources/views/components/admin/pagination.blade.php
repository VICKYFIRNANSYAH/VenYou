@props(['paginator'])

@if (isset($paginator) && $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $paginator->total() > 0)
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between px-5 py-3.5 border-t border-line bg-surface text-xs text-muted">
        <div>
            Menampilkan <span class="font-semibold text-ink">{{ $paginator->firstItem() }}</span> sampai <span class="font-semibold text-ink">{{ $paginator->lastItem() }}</span> dari <span class="font-semibold text-ink">{{ $paginator->total() }}</span> data
        </div>

        @if ($paginator->hasPages())
            <nav role="navigation" aria-label="Navigasi Halaman" class="flex items-center gap-1">
                {{-- Tombol Sebelumnya --}}
                @if ($paginator->onFirstPage())
                    <span class="btn btn-ghost btn-sm !py-1 !px-2.5 opacity-40 cursor-not-allowed inline-flex items-center gap-1">
                        <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                        <span>Sebelumnya</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-ghost btn-sm !py-1 !px-2.5 text-ink hover:text-brand inline-flex items-center gap-1">
                        <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                        <span>Sebelumnya</span>
                    </a>
                @endif

                {{-- Nomor Halaman --}}
                <div class="flex items-center gap-1 mx-1">
                    @foreach ($paginator->links()->elements as $element)
                        @if (is_string($element))
                            <span class="px-2 py-1 text-muted">{{ $element }}</span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span class="px-2.5 py-1 rounded-lg bg-brand text-white font-bold">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="px-2.5 py-1 rounded-lg text-ink hover:bg-canvas font-medium transition-colors">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </div>

                {{-- Tombol Berikutnya --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-ghost btn-sm !py-1 !px-2.5 text-ink hover:text-brand inline-flex items-center gap-1">
                        <span>Berikutnya</span>
                        <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                    </a>
                @else
                    <span class="btn btn-ghost btn-sm !py-1 !px-2.5 opacity-40 cursor-not-allowed inline-flex items-center gap-1">
                        <span>Berikutnya</span>
                        <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                    </span>
                @endif
            </nav>
        @endif
    </div>
@endif
