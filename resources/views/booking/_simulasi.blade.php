{{-- Production dengan pembayaran sandbox: pemesanan hanya simulasi (tugas kuliah). --}}
@if (app()->environment('production') && config('vinsiapay.environment') === 'sandbox')
    <p class="text-center text-[11px] text-muted">Simulasi: tidak ada uang yang ditagih dan pesanan tidak diteruskan ke venue.</p>
@endif
