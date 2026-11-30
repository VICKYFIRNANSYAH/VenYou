{{--
    Sistem notifikasi toast & dialog konfirmasi global VenYou.
    Dimuat di semua layout (app, admin, guest) sehingga pesan dari controller
    (with('success'), with('error'), with('warning'), with('info'), validasi form)
    langsung tampil seragam dalam bentuk toast melayang di pojok kanan atas.
--}}
<div id="toast-container" class="fixed top-4 right-4 z-[9999] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none p-4 sm:p-0" aria-live="polite" aria-atomic="true">
    @if (session('success') || session('status'))
        <x-toast type="success" :message="session('success') ?? session('status')" />
    @endif

    @if (session('error'))
        <x-toast type="error" :message="session('error')" />
    @endif

    @if (session('warning'))
        <x-toast type="warning" :message="session('warning')" />
    @endif

    @if (session('info'))
        <x-toast type="info" :message="session('info')" />
    @endif

    @if ($errors->any())
        <x-toast type="error" title="Periksa Input Anda">
            <ul class="mt-1 list-disc list-inside space-y-0.5 text-xs text-muted">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-toast>
    @endif
</div>

{{-- Dialog Konfirmasi Global (pengganti confirm() browser) --}}
<x-confirm-dialog />
