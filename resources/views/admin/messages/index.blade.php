@extends('layouts.admin')

@section('title', 'Kotak Pesan')

@section('content')
    <x-admin.page-header title="Kotak Pesan" subtitle="Pesan, pertanyaan, dan permohonan kemitraan yang dikirim melalui formulir kontak.">
    </x-admin.page-header>

    @if ($isDemo)
        <div class="mb-6 flex items-start gap-3 rounded-card border border-brand/25 bg-brand-soft px-4 py-3 text-sm" role="status">
            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-brand" />
            <p class="text-muted"><span class="font-semibold text-ink">Pratinjau data contoh.</span> Data pesan ini adalah simulasi; data asli bersumber dari formulir kontak publik.</p>
        </div>
    @endif

    {{-- Ringkasan Metrik Status --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="card p-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted uppercase tracking-wider">Total Pesan</p>
                <p class="text-2xl font-bold font-display text-ink mt-1">{{ $totalCount }}</p>
            </div>
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand/10 text-brand">
                <x-icon name="inbox" class="h-5 w-5" />
            </span>
        </div>

        <div class="card p-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted uppercase tracking-wider">Belum Dibaca</p>
                <p id="stat-unread-count" class="text-2xl font-bold font-display text-warning mt-1">{{ $unreadCount }}</p>
            </div>
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-warning/10 text-warning">
                <x-icon name="bell" class="h-5 w-5" />
            </span>
        </div>

        <div class="card p-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted uppercase tracking-wider">Sudah Dibaca</p>
                <p class="text-2xl font-bold font-display text-ink mt-1">{{ $readCount }}</p>
            </div>
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-muted/10 text-muted">
                <x-icon name="check-circle" class="h-5 w-5" />
            </span>
        </div>
    </div>

    {{-- Bulk Action Toolbar --}}
    <div id="message-bulk-bar" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-40 items-center gap-3 bg-surface border border-line shadow-2xl px-5 py-3 rounded-2xl animate-slide-up">
        <span class="text-xs font-bold text-ink whitespace-nowrap">
            <span id="message-bulk-count" class="tabular text-brand">0</span> pesan dipilih
        </span>
        <span class="h-4 w-px bg-line"></span>
        <form method="POST" action="{{ route('admin.messages.bulk') }}" id="form-message-bulk-action" class="inline-flex items-center gap-2">
            @csrf
            <div id="message-bulk-inputs-container"></div>
            <button type="submit" name="action" value="mark_read" class="btn btn-secondary !py-1 !px-2.5 text-xs text-brand hover:bg-brand/10">
                <x-icon name="check" class="h-3.5 w-3.5" />Tandai Dibaca
            </button>
            <button type="submit" name="action" value="mark_unread" class="btn btn-secondary !py-1 !px-2.5 text-xs text-muted hover:bg-canvas">
                <x-icon name="eye-off" class="h-3.5 w-3.5" />Tandai Belum Dibaca
            </button>
            @if (auth()->user()?->hasPermission('message-delete') ?? true)
                <button type="submit" name="action" value="delete" data-confirm="Apakah Anda yakin ingin menghapus pesan yang dipilih?" data-confirm-title="Hapus Pesan Terpilih" class="btn btn-secondary !py-1 !px-2.5 text-xs text-danger hover:bg-danger/10">
                    <x-icon name="trash" class="h-3.5 w-3.5" />Hapus
                </button>
            @endif
        </form>
    </div>

    {{-- Filter Tab Status Pesan --}}
    @php
        $tabItems = [
            'all' => ['label' => 'Semua Pesan', 'count' => $totalCount],
            'unread' => ['label' => 'Belum Dibaca', 'count' => $unreadCount],
            'read' => ['label' => 'Sudah Dibaca', 'count' => $readCount],
        ];
    @endphp
    <div class="flex items-center gap-1.5 border-b border-line mb-4 overflow-x-auto text-xs font-semibold scrollbar-none">
        @foreach ($tabItems as $key => $tab)
            <a href="{{ route('admin.messages.index', array_merge(request()->except('page'), ['tab' => $key])) }}"
               class="relative pb-2.5 px-3 whitespace-nowrap transition-colors {{ ($currentTab ?? 'all') === $key ? 'text-brand border-b-2 border-brand font-bold' : 'text-muted hover:text-ink' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="ml-1.5 px-1.5 py-0.2 rounded text-[10px] tabular {{ ($currentTab ?? 'all') === $key ? 'bg-brand/15 text-brand font-bold' : 'bg-canvas text-muted border border-line' }}">
                    {{ $tab['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    @if (count($messages))
        <div class="card animate-fade-up overflow-hidden">
            <x-admin.toolbar target="#tabel-pesan" placeholder="Cari nama, email, topik, atau isi pesan..." :statuses="['unread' => 'Belum Dibaca', 'read' => 'Sudah Dibaca']" />

            <div class="overflow-x-auto">
                <table id="tabel-pesan" class="data-table">
                    <thead>
                        <tr>
                            <th class="w-10 text-center" data-sortable="false">
                                <input type="checkbox" id="check-all-messages" onchange="toggleSelectAllMessages(this.checked)" class="rounded border-line text-brand focus:ring-brand" title="Pilih Semua">
                            </th>
                            <th>WAKTU</th>
                            <th>PENGIRIM</th>
                            <th>TOPIK</th>
                            <th>PESAN</th>
                            <th>STATUS</th>
                            <th class="w-36 text-center" data-sortable="false">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $msg)
                            @php
                                $statusKey = $msg->is_read ? 'read' : 'unread';
                                $avatarInitials = collect(explode(' ', trim($msg->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') ?: 'U';
                            @endphp
                            <tr id="message-row-{{ $msg->id }}" data-status="{{ $statusKey }}" class="{{ ! $msg->is_read ? 'bg-brand-soft/40 font-medium' : '' }}">
                                <td class="text-center">
                                    @if (!empty($msg->id) && !$isDemo)
                                        <input type="checkbox" class="message-select-checkbox rounded border-line text-brand focus:ring-brand" value="{{ $msg->id }}" onchange="handleMessageSelectChange(this)">
                                    @else
                                        <input type="checkbox" disabled class="rounded border-line text-muted/30 opacity-30 cursor-not-allowed">
                                    @endif
                                </td>
                                <td class="whitespace-nowrap text-xs text-muted" data-sort-value="{{ $msg->created_at->timestamp }}">
                                    {{ $msg->created_at->format('d M Y, H:i') }}
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded bg-brand/10 text-xs font-bold text-brand">
                                            {{ $avatarInitials }}
                                        </span>
                                        <div>
                                            <p class="font-semibold text-ink leading-tight">{{ $msg->name }}</p>
                                            <p class="text-xs text-muted font-mono mt-0.5">{{ $msg->email }}</p>
                                            @if ($msg->phone)
                                                <p class="text-[11px] text-muted font-mono">{{ $msg->phone }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="inline-block text-xs font-medium text-ink whitespace-nowrap">
                                        {{ $msg->short_topic_label ?? $msg->topic_label }}
                                    </span>
                                </td>
                                <td class="max-w-xs truncate text-xs text-muted" title="{{ $msg->message }}">
                                    {{ Str::limit($msg->message, 65) }}
                                </td>
                                <td class="col-status">
                                    <x-admin.status :value="$statusKey" />
                                </td>
                                <td class="text-center">
                                    <div class="inline-flex items-center justify-center gap-1 whitespace-nowrap">
                                        {{-- Tombol Buka Modal Detail --}}
                                        <button type="button"
                                                onclick="openMessageModal({{ $msg->id }}, {{ json_encode([
                                                    'id' => $msg->id,
                                                    'name' => $msg->name,
                                                    'email' => $msg->email,
                                                    'phone' => $msg->phone ?? '-',
                                                    'topic_label' => $msg->topic_label,
                                                    'message' => $msg->message,
                                                    'created_at' => $msg->created_at->format('d M Y, H:i'),
                                                    'whatsapp_url' => $msg->whatsapp_url,
                                                    'mailto_url' => 'mailto:'.$msg->email.'?subject='.rawurlencode('Tanggapan VenYou: '.$msg->topic_label),
                                                    'is_read' => (bool) $msg->is_read,
                                                    'isDemo' => $isDemo,
                                                ]) }})"
                                                class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand"
                                                title="Baca detail pesan lengkap"
                                                aria-label="Detail">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </button>

                                        {{-- Tombol WhatsApp Cepat (jika ada nomor) --}}
                                        @if ($msg->whatsapp_url)
                                            <a href="{{ $msg->whatsapp_url }}" target="_blank"
                                               class="btn btn-ghost btn-icon !h-8 !w-8 text-emerald-600 hover:bg-emerald-500/10"
                                               title="Balas via WhatsApp"
                                               aria-label="WhatsApp">
                                                <x-icon name="phone" class="h-4 w-4" />
                                            </a>
                                        @endif

                                        {{-- Toggle Status Baca --}}
                                        @if (! $isDemo)
                                            <form action="{{ route('admin.messages.toggle-read', $msg->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand btn-toggle-read"
                                                        title="{{ $msg->is_read ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}"
                                                        aria-label="Status Baca">
                                                    <x-icon :name="$msg->is_read ? 'eye-off' : 'check'" class="h-4 w-4" />
                                                </button>
                                            </form>

                                            {{-- Hapus Pesan --}}
                                            @if (auth()->user()?->hasPermission('message-delete') ?? true)
                                                <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" class="inline"
                                                      data-confirm="Apakah Anda yakin ingin menghapus pesan dari {{ $msg->name }}?" data-confirm-title="Hapus Pesan Masuk">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-ghost btn-icon !h-8 !w-8 text-muted hover:text-danger hover:bg-danger/10"
                                                            title="Hapus pesan"
                                                            aria-label="Hapus">
                                                        <x-icon name="trash" class="h-4 w-4" />
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-admin.empty-state data-table-empty="#tabel-pesan" class="hidden" icon="search" title="Tidak ada pesan yang sesuai" text="Coba gunakan kata kunci pencarian atau filter status yang lain." />

            @if ($messages instanceof \Illuminate\Pagination\AbstractPaginator)
                <x-admin.pagination :paginator="$messages" />
            @endif
        </div>
    @else
        <div class="card animate-fade-up">
            <x-admin.empty-state icon="inbox" title="Kotak pesan masih kosong"
                                 text="Seluruh pesan, pertanyaan, dan permohonan kemitraan dari pengunjung form kontak akan terkumpul dan dapat dibaca di sini." />
        </div>
    @endif

    {{-- Modal Detail Pesan --}}
    <dialog id="modal-baca-pesan" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-hidden rounded-xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
        <div class="flex flex-col max-h-[90vh]">
            <div class="flex items-center justify-between border-b border-line px-6 py-4 bg-surface shrink-0">
                <h3 class="text-base sm:text-lg font-bold font-display text-ink">Detail Pesan Masuk</h3>
                <button type="button" onclick="closeMessageModal()" class="flex h-8 w-8 items-center justify-center rounded border border-line text-muted transition-colors hover:bg-canvas hover:text-ink" aria-label="Tutup dialog">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>

            <div class="p-6 space-y-5 overflow-y-auto flex-1 bg-canvas/30">
                <div>
                    <div class="text-[11px] font-bold text-muted uppercase tracking-wider mb-2">INFORMASI PENGIRIM & PESAN</div>
                    <div class="rounded-lg border border-line bg-surface p-4 sm:p-5 shadow-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4">
                            <div class="space-y-3.5">
                                <div>
                                    <div class="text-[11px] font-semibold text-muted uppercase tracking-wider">Nama Pengirim</div>
                                    <div id="modal-nama" class="mt-0.5 text-sm font-semibold text-ink"></div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-semibold text-muted uppercase tracking-wider">Email</div>
                                    <div id="modal-email" class="mt-0.5 text-sm font-mono text-ink"></div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-semibold text-muted uppercase tracking-wider">No. WhatsApp / Telepon</div>
                                    <div id="modal-phone" class="mt-0.5 text-sm font-mono text-ink"></div>
                                </div>
                            </div>

                            <div class="space-y-3.5">
                                <div>
                                    <div class="text-[11px] font-semibold text-muted uppercase tracking-wider">Topik Pesan</div>
                                    <div id="modal-topik" class="mt-0.5 text-sm font-semibold text-ink"></div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-semibold text-muted uppercase tracking-wider">Waktu Masuk</div>
                                    <div id="modal-waktu" class="mt-0.5 text-sm text-ink"></div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-semibold text-muted uppercase tracking-wider">Status Pesan</div>
                                    <div id="modal-status-badge" class="mt-1"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="text-[11px] font-bold text-muted uppercase tracking-wider mb-2">ISI PESAN</div>
                    <div class="rounded-lg border border-line bg-surface p-4 sm:p-5 shadow-xs">
                        <div id="modal-isi-pesan" class="text-sm text-ink leading-relaxed whitespace-pre-wrap min-h-[90px]"></div>
                    </div>
                </div>

                <div>
                    <div class="text-[11px] font-bold text-muted uppercase tracking-wider mb-2">TINDAK LANJUT CEPAT</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div id="modal-card-wa" class="flex items-center justify-between rounded-lg border border-line p-3 bg-surface">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-emerald-500/10 text-emerald-600">
                                    <x-icon name="phone" class="h-4 w-4" />
                                </span>
                                <div>
                                    <p class="text-xs font-semibold text-ink">Balas via WhatsApp</p>
                                    <p id="modal-sub-wa" class="text-[11px] text-muted">Buka chat WhatsApp</p>
                                </div>
                            </div>
                            <a id="modal-btn-wa" href="#" target="_blank" class="btn btn-secondary btn-sm !py-1 !px-2.5 text-xs text-emerald-600 hover:bg-emerald-50 whitespace-nowrap">
                                Hubungi
                            </a>
                        </div>

                        <div class="flex items-center justify-between rounded-lg border border-line p-3 bg-surface">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-brand/10 text-brand">
                                    <x-icon name="mail" class="h-4 w-4" />
                                </span>
                                <div>
                                    <p class="text-xs font-semibold text-ink">Balas via Email</p>
                                    <p class="text-[11px] text-muted">Buka email client default</p>
                                </div>
                            </div>
                            <a id="modal-btn-email" href="#" class="btn btn-secondary btn-sm !py-1 !px-2.5 text-xs text-brand hover:bg-brand/10 whitespace-nowrap">
                                Kirim Email
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end border-t border-line px-6 py-3.5 bg-surface shrink-0">
                <button type="button" onclick="closeMessageModal()" class="btn btn-secondary btn-sm px-6">
                    Tutup
                </button>
            </div>
        </div>
    </dialog>

    {{-- Script Modal & Interaktivitas --}}
    <script>
        function populateModal(data) {
            document.getElementById('modal-nama').textContent = data.name || '-';
            document.getElementById('modal-email').textContent = data.email || '-';
            document.getElementById('modal-phone').textContent = (data.phone && data.phone !== '-') ? data.phone : '-';
            document.getElementById('modal-topik').textContent = data.topic_label || 'Pesan Masuk';
            document.getElementById('modal-waktu').textContent = data.created_at || '-';
            document.getElementById('modal-isi-pesan').textContent = data.message || '';

            const statusBadgeEl = document.getElementById('modal-status-badge');
            if (statusBadgeEl) {
                if (data.is_read) {
                    statusBadgeEl.innerHTML = `
                        <span class="inline-flex items-center justify-center whitespace-nowrap" style="background-color: #e2e8f0; color: #475569; border: 1px solid #cbd5e1; border-radius: var(--radius-md); padding: 2px 8px; font-size: 11px; font-weight: 600; line-height: 1.3;">
                            Sudah Dibaca
                        </span>
                    `;
                } else {
                    statusBadgeEl.innerHTML = `
                        <span class="inline-flex items-center justify-center whitespace-nowrap" style="background-color: #ffe5cc; color: #c45e00; border: 1px solid #ffca99; border-radius: var(--radius-md); padding: 2px 8px; font-size: 11px; font-weight: 600; line-height: 1.3;">
                            Belum Dibaca
                        </span>
                    `;
                }
            }

            const waBtn = document.getElementById('modal-btn-wa');
            const waSub = document.getElementById('modal-sub-wa');
            if (waBtn) {
                if (data.whatsapp_url) {
                    waBtn.href = data.whatsapp_url;
                    waBtn.classList.remove('pointer-events-none', 'opacity-50');
                    if (waSub) waSub.textContent = data.phone || 'Nomor tersedia';
                } else {
                    waBtn.removeAttribute('href');
                    waBtn.classList.add('pointer-events-none', 'opacity-50');
                    if (waSub) waSub.textContent = 'Nomor tidak tersedia';
                }
            }

            const emailBtn = document.getElementById('modal-btn-email');
            if (emailBtn) {
                emailBtn.href = data.mailto_url || ('mailto:' + (data.email || ''));
            }
        }

        async function openMessageModal(id, initialData) {
            populateModal(initialData);

            const modal = document.getElementById('modal-baca-pesan');
            if (modal && typeof modal.showModal === 'function') {
                modal.showModal();
            }

            // Jika pesan belum dibaca dan bukan demo data, otomatis sinkronkan tanda dibaca via endpoint show
            if (!initialData.isDemo && id && !initialData.is_read) {
                try {
                    const res = await fetch('/admin/pesan-masuk/' + id, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (res.ok) {
                        const updatedData = await res.json();
                        populateModal(updatedData);
                        markRowAsReadInDOM(id);
                    }
                } catch (e) {
                    // Fallback jika request gagal
                }
            }
        }

        function closeMessageModal() {
            const modal = document.getElementById('modal-baca-pesan');
            if (modal && typeof modal.close === 'function') {
                modal.close();
            }
        }

        function markRowAsReadInDOM(id) {
            const row = document.getElementById('message-row-' + id);
            if (!row) return;

            row.classList.remove('bg-brand-soft/40', 'font-medium');
            row.setAttribute('data-status', 'read');

            const statusCell = row.querySelector('.col-status');
            if (statusCell) {
                statusCell.innerHTML = `
                    <span class="inline-flex items-center justify-center whitespace-nowrap" style="background-color: #e2e8f0; color: #475569; border: 1px solid #cbd5e1; border-radius: var(--radius-md); padding: 2px 8px; font-size: 11px; font-weight: 600; line-height: 1.3; letter-spacing: 0.02em;">
                        Sudah Dibaca
                    </span>
                `;
            }

            const toggleBtn = row.querySelector('.btn-toggle-read');
            if (toggleBtn) {
                toggleBtn.setAttribute('title', 'Tandai belum dibaca');
                toggleBtn.innerHTML = `<svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>`;
            }

            const unreadStat = document.getElementById('stat-unread-count');
            if (unreadStat) {
                const current = parseInt(unreadStat.textContent, 10);
                if (!isNaN(current) && current > 0) {
                    unreadStat.textContent = current - 1;
                }
            }
        }

        const messageModalEl = document.getElementById('modal-baca-pesan');
        if (messageModalEl) {
            messageModalEl.addEventListener('click', function (e) {
                if (e.target === this) {
                    closeMessageModal();
                }
            });
        }

        // Seleksi baris dan bulk action
        function handleMessageSelectChange(checkbox) {
            const tr = checkbox.closest('tr');
            if (tr) {
                tr.classList.toggle('row-selected', checkbox.checked);
            }
            const allCheckboxes = Array.from(document.querySelectorAll('.message-select-checkbox'));
            const master = document.getElementById('check-all-messages');
            if (master && allCheckboxes.length > 0) {
                master.checked = allCheckboxes.every(cb => cb.checked);
                master.indeterminate = !master.checked && allCheckboxes.some(cb => cb.checked);
            }
            updateMessageBulkBar();
        }

        function toggleSelectAllMessages(checked) {
            const checkboxes = document.querySelectorAll('.message-select-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = checked;
                const tr = cb.closest('tr');
                if (tr) {
                    tr.classList.toggle('row-selected', checked);
                }
            });
            updateMessageBulkBar();
        }

        function updateMessageBulkBar() {
            const checked = Array.from(document.querySelectorAll('.message-select-checkbox:checked'));
            const bulkBar = document.getElementById('message-bulk-bar');
            const countSpan = document.getElementById('message-bulk-count');
            const container = document.getElementById('message-bulk-inputs-container');

            if (countSpan) countSpan.textContent = checked.length;

            if (container) {
                container.innerHTML = '';
                checked.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    container.appendChild(input);
                });
            }

            if (bulkBar) {
                if (checked.length > 0) {
                    bulkBar.classList.remove('hidden');
                    bulkBar.classList.add('flex');
                } else {
                    bulkBar.classList.add('hidden');
                    bulkBar.classList.remove('flex');
                }
            }
        }
    </script>
@endsection
