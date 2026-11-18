@if (session('success'))
    <div class="mb-4 flex items-center gap-2.5 rounded-lg border border-line bg-surface px-4 py-3 text-sm text-ink">
        <span class="status-dot bg-status-completed"></span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="mb-4 flex items-center gap-2.5 rounded-lg border border-line bg-surface px-4 py-3 text-sm text-ink">
        <span class="status-dot bg-status-noshow"></span>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if (session('warning'))
    <div class="mb-4 flex items-center gap-2.5 rounded-lg border border-line bg-surface px-4 py-3 text-sm text-ink">
        <span class="status-dot bg-brand"></span>
        <span>{{ session('warning') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-lg border border-line bg-surface px-4 py-3 text-sm text-ink">
        <div class="flex items-center gap-2 font-semibold mb-1.5">
            <span class="status-dot bg-status-noshow"></span>
            <span>Terjadi kesalahan pada input:</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 text-muted">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
