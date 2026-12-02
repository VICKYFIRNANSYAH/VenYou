@php
    $chatbotOnline = app(\App\Services\Chatbot\AiClientService::class)->isConfigured();
@endphp

<div
    id="venyou-chatbot"
    data-history-url="{{ route('chatbot.history') }}"
    data-send-url="{{ route('chatbot.send') }}"
    data-nearest-url="{{ route('chatbot.nearest') }}"
    data-book-url="{{ route('chatbot.book') }}"
    data-reset-url="{{ route('chatbot.reset') }}"
    data-terms-url="{{ route('terms') }}"
    data-configured="{{ $chatbotOnline ? '1' : '0' }}"
    class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3"
>
    {{-- Panel Floating Chatbot (tersembunyi sampai tombol diklik) --}}
    <section
        id="chatbot-panel"
        aria-label="Asisten VenYou"
        class="hidden w-[calc(100vw-2rem)] sm:w-[400px] flex-col overflow-hidden rounded-2xl border border-line bg-surface shadow-pop"
        style="height: min(76vh, 580px);"
    >
        {{-- Header --}}
        <header class="flex items-center justify-between gap-3 border-b border-line bg-brand px-4 py-3 text-brand-ink">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15">
                    <x-icon name="message-circle" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <h2 class="truncate text-sm font-bold leading-tight">Asisten VenYou</h2>
                    <p class="truncate text-[11px] text-white/80">Rekomendasi venue, jarak &amp; booking cepat</p>
                </div>
            </div>

            <div class="flex items-center gap-1 shrink-0">
                <span
                    id="chatbot-status-badge"
                    title="Status koneksi asisten"
                    class="mr-1 inline-flex items-center gap-1.5 rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-semibold text-white"
                >
                    <span
                        id="chatbot-status-dot"
                        class="h-1.5 w-1.5 rounded-full {{ $chatbotOnline ? 'bg-emerald-300' : 'bg-rose-300' }}"
                    ></span>
                    <span id="chatbot-status-text">{{ $chatbotOnline ? 'On' : 'Off' }}</span>
                </span>
                <button
                    type="button"
                    id="chatbot-locate-btn"
                    title="Bagikan lokasi terdekat"
                    class="rounded-lg p-1.5 text-white/85 transition hover:bg-white/15 hover:text-white"
                >
                    <x-icon name="pin" class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    id="chatbot-reset-btn"
                    title="Mulai obrolan baru"
                    class="rounded-lg p-1.5 text-white/85 transition hover:bg-white/15 hover:text-white"
                >
                    <x-icon name="rotate-cw" class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    id="chatbot-close-btn"
                    aria-label="Tutup chatbot"
                    class="rounded-lg p-1.5 text-white/85 transition hover:bg-white/15 hover:text-white"
                >
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        </header>

        {{-- Status Lokasi GPS --}}
        <div
            id="chatbot-location-bar"
            class="hidden items-center justify-between gap-2 border-b border-line bg-brand-soft px-4 py-1.5 text-[11px] text-brand"
        >
            <span class="flex items-center gap-1.5 font-medium truncate">
                <x-icon name="pin" class="h-3.5 w-3.5 shrink-0" />
                <span id="chatbot-location-text" class="truncate">Lokasi GPS aktif</span>
            </span>
            <button
                type="button"
                id="chatbot-toggle-area-btn"
                class="shrink-0 font-semibold underline hover:text-brand-hover"
            >
                Pilih area
            </button>
        </div>

        {{-- Pemilih Area Manual (fallback bila GPS browser tidak tersedia / ditolak) --}}
        <div
            id="chatbot-area-bar"
            class="hidden border-b border-line bg-surface px-4 py-2 text-[11px]"
        >
            <div class="mb-1.5 flex items-center justify-between gap-2">
                <span class="font-semibold text-ink">Pilih patokan lokasi terdekat:</span>
                <button type="button" id="chatbot-close-area-btn" class="text-muted hover:text-ink">Tutup</button>
            </div>
            <div class="flex flex-wrap gap-1.5">
                @foreach (['UNESA Ketintang', 'Surabaya Barat', 'Surabaya Timur', 'Surabaya Utara', 'Waru Sidoarjo', 'Malang'] as $areaOption)
                    <button
                        type="button"
                        data-chat-area="{{ $areaOption }}"
                        class="rounded-full border border-line bg-canvas px-2.5 py-1 text-[11px] font-medium text-ink transition hover:border-brand hover:text-brand"
                    >
                        {{ $areaOption }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Daftar Pesan --}}
        <div
            id="chatbot-messages"
            class="flex-1 space-y-3 overflow-y-auto bg-canvas px-4 py-4 text-xs"
        ></div>

        {{-- Pintasan Prompt Cepat --}}
        <div class="flex flex-wrap gap-1.5 border-t border-line bg-surface px-3 py-2">
            <button
                type="button"
                data-chat-prompt="Rekomendasikan lapangan futsal terbaik hari ini"
                class="rounded-full border border-line bg-canvas px-2.5 py-1 text-[11px] font-medium text-ink transition hover:border-brand hover:text-brand"
            >
                Rekomendasi Futsal
            </button>
            <button
                type="button"
                id="chatbot-nearest-chip"
                class="inline-flex items-center gap-1 rounded-full border border-line bg-canvas px-2.5 py-1 text-[11px] font-medium text-ink transition hover:border-brand hover:text-brand"
            >
                <x-icon name="pin" class="h-3 w-3 text-brand" /> Venue Terdekat
            </button>
            <button
                type="button"
                data-chat-prompt="Cek riwayat pesanan terakhir saya"
                class="rounded-full border border-line bg-canvas px-2.5 py-1 text-[11px] font-medium text-ink transition hover:border-brand hover:text-brand"
            >
                Pesanan Saya
            </button>
        </div>

        {{-- Form Input Pesan --}}
        <form id="chatbot-form" class="flex items-center gap-2 border-t border-line bg-surface p-3">
            <input
                id="chatbot-input"
                type="text"
                maxlength="1000"
                autocomplete="off"
                placeholder="Cari venue, lokasi terdekat, atau pesan..."
                class="input flex-1 !py-2 !text-xs"
            >
            <button
                type="submit"
                id="chatbot-submit-btn"
                aria-label="Kirim pesan"
                class="btn btn-primary shrink-0 !p-2.5"
            >
                <x-icon name="send" class="h-4 w-4" />
            </button>
        </form>
    </section>

    {{-- Tombol Launcher Floating Pojok Kanan Bawah --}}
    <button
        type="button"
        id="chatbot-launcher"
        aria-expanded="false"
        aria-controls="chatbot-panel"
        class="group relative inline-flex cursor-pointer items-center gap-2.5 overflow-hidden rounded-full bg-brand px-4.5 py-3 text-sm font-semibold text-brand-ink shadow-float ring-1 ring-white/25 transition-all duration-300 ease-out hover:-translate-y-1 hover:scale-[1.04] hover:bg-brand-hover hover:shadow-pop hover:ring-4 hover:ring-brand/25 active:translate-y-0 active:scale-95 focus:outline-none focus:ring-4 focus:ring-brand/30"
    >
        <span
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/25 to-transparent transition-transform duration-700 ease-out group-hover:translate-x-full"
        ></span>
        <span class="relative flex h-6 w-6 items-center justify-center rounded-full bg-white/15 transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6">
            <x-icon name="message-circle" class="h-4 w-4" />
        </span>
        <span class="relative hidden tracking-tight sm:inline">Asisten Venue</span>
    </button>
</div>
