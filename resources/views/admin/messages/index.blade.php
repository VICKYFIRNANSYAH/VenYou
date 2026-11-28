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

    {{-- Kartu Statistik Ringkas --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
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
                <p class="text-2xl font-bold font-display text-warning mt-1">{{ $unreadCount }}</p>
            </div>
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-warning/10 text-warning">
                <x-icon name="bell" class="h-5 w-5" />
            </span>
        </div>

        <div class="card p-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted uppercase tracking-wider">Topik Booking</p>
                <p class="text-2xl font-bold font-display text-ink mt-1">{{ $bookingCount }}</p>
            </div>
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-info/10 text-info">
                <x-icon name="calendar" class="h-5 w-5" />
            </span>
        </div>

        <div class="card p-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted uppercase tracking-wider">Kemitraan</p>
                <p class="text-2xl font-bold font-display text-success mt-1">{{ $partnershipCount }}</p>
            </div>
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-success/10 text-success">
                <x-icon name="building" class="h-5 w-5" />
            </span>
        </div>
    </div>

    @if (count($messages))
        <div class="card animate-fade-up overflow-hidden">
            <x-admin.toolbar target="#tabel-pesan" placeholder="Cari nama, email, atau isi pesan..." :statuses="['unread' => 'Belum Dibaca', 'read' => 'Sudah Dibaca']" />

            <div class="overflow-x-auto">
                <table id="tabel-pesan" class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pengirim</th>
                            <th>Topik</th>
                            <th>Pesan</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $msg)
                            @php
                                $statusKey = $msg->is_read ? 'read' : 'unread';
                                $topicTone = match ($msg->topic) {
                                    'booking' => 'bg-info/10 text-info border-info/20',
                                    'payment' => 'bg-warning/10 text-warning border-warning/20',
                                    'partnership' => 'bg-success/10 text-success border-success/20',
                                    default => 'bg-muted/10 text-muted border-line',
                                };
                            @endphp
                            <tr data-status="{{ $statusKey }}" class="{{ ! $msg->is_read ? 'bg-brand-soft/40 font-medium' : '' }}">
                                <td class="whitespace-nowrap text-xs text-muted" data-sort-value="{{ $msg->created_at->timestamp }}">
                                    {{ $msg->created_at->format('d M Y, H:i') }}
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand/10 text-xs font-bold text-brand">
                                            {{ collect(explode(' ', $msg->name))->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') }}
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
                                    <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-xs font-semibold {{ $topicTone }}">
                                        {{ $msg->topic_label }}
                                    </span>
                                </td>
                                <td class="max-w-xs truncate text-xs text-muted" title="{{ $msg->message }}">
                                    {{ Str::limit($msg->message, 65) }}
                                </td>
                                <td>
                                    @if ($msg->is_read)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-muted/10 px-2 py-0.5 text-[11px] font-medium text-muted">
                                            <span class="h-1.5 w-1.5 rounded-full bg-muted"></span>
                                            Dibaca
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-brand/10 px-2 py-0.5 text-[11px] font-bold text-brand">
                                            <span class="h-1.5 w-1.5 rounded-full bg-brand animate-pulse"></span>
                                            Baru
                                        </span>
                                    @endif
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5 justify-end">
                                        {{-- Tombol Buka Modal Detail --}}
                                        <button type="button"
                                                onclick="openMessageModal({{ json_encode([
                                                    'id' => $msg->id,
                                                    'name' => $msg->name,
                                                    'email' => $msg->email,
                                                    'phone' => $msg->phone ?? '-',
                                                    'topic_label' => $msg->topic_label,
                                                    'message' => $msg->message,
                                                    'created_at' => $msg->created_at->format('d M Y, H:i'),
                                                    'whatsapp_url' => $msg->whatsapp_url,
                                                    'mailto_url' => 'mailto:'.$msg->email.'?subject='.rawurlencode('Tanggapan VenYou: '.$msg->topic_label),
                                                    'toggle_url' => $isDemo ? '#' : route('admin.messages.toggle-read', $msg->id),
                                                    'is_read' => $msg->is_read,
                                                ]) }})"
                                                class="btn btn-secondary btn-sm"
                                                title="Baca pesan lengkap">
                                            <x-icon name="eye" class="h-3.5 w-3.5" />
                                            <span>Baca</span>
                                        </button>

                                        {{-- Tombol WhatsApp Cepat (jika ada nomor) --}}
                                        @if ($msg->whatsapp_url)
                                            <a href="{{ $msg->whatsapp_url }}" target="_blank"
                                               class="btn btn-sm bg-emerald-600/10 text-emerald-600 hover:bg-emerald-600 hover:text-white"
                                               title="Balas via WhatsApp">
                                                <x-icon name="phone" class="h-3.5 w-3.5" />
                                            </a>
                                        @endif

                                        {{-- Toggle Status Baca --}}
                                        @if (! $isDemo)
                                            <form action="{{ route('admin.messages.toggle-read', $msg->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="btn btn-ghost btn-sm text-muted hover:text-ink"
                                                        title="{{ $msg->is_read ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}">
                                                    <x-icon :name="$msg->is_read ? 'eye-off' : 'check'" class="h-3.5 w-3.5" />
                                                </button>
                                            </form>

                                            {{-- Hapus Pesan --}}
                                            <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan dari {{ $msg->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-ghost btn-sm text-danger hover:bg-danger/10"
                                                        title="Hapus pesan">
                                                    <x-icon name="x" class="h-3.5 w-3.5" />
                                                </button>
                                            </form>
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

    {{-- Modal Baca Pesan Lengkap --}}
    <div id="modal-baca-pesan" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6 backdrop-blur-xs flex items-center justify-center">
        <div class="relative w-full max-w-xl rounded-2xl bg-surface border border-line p-6 shadow-pop animate-scale-in">
            <div class="flex items-start justify-between border-b border-line pb-4">
                <div>
                    <span id="modal-topik" class="inline-flex items-center rounded-md border bg-brand-soft px-2.5 py-0.5 text-xs font-bold text-brand"></span>
                    <h3 id="modal-nama" class="mt-2 text-lg font-bold font-display text-ink"></h3>
                    <p id="modal-kontak" class="text-xs text-muted font-mono mt-0.5"></p>
                </div>
                <button type="button" onclick="closeMessageModal()" class="rounded-lg p-1.5 text-muted hover:bg-canvas hover:text-ink">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="py-5">
                <p class="text-[11px] font-semibold text-muted uppercase tracking-wider mb-2">Isi Pesan:</p>
                <div id="modal-isi-pesan" class="rounded-xl bg-canvas p-4 text-sm text-ink leading-relaxed whitespace-pre-wrap border border-line"></div>
                <p id="modal-waktu" class="mt-2.5 text-right text-xs text-muted"></p>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
                <div class="flex items-center gap-2">
                    <a id="modal-btn-wa" href="#" target="_blank" class="btn btn-sm bg-emerald-600 text-white hover:bg-emerald-700 flex items-center gap-1.5">
                        <x-icon name="phone" class="h-3.5 w-3.5" />
                        <span>Balas WhatsApp</span>
                    </a>
                    <a id="modal-btn-email" href="#" class="btn btn-secondary btn-sm flex items-center gap-1.5">
                        <x-icon name="mail" class="h-3.5 w-3.5" />
                        <span>Kirim Email</span>
                    </a>
                </div>
                <button type="button" onclick="closeMessageModal()" class="btn btn-ghost btn-sm">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- Script Modal --}}
    <script>
        function openMessageModal(data) {
            document.getElementById('modal-topik').textContent = data.topic_label;
            document.getElementById('modal-nama').textContent = data.name;
            document.getElementById('modal-kontak').textContent = data.email + (data.phone && data.phone !== '-' ? ' · ' + data.phone : '');
            document.getElementById('modal-isi-pesan').textContent = data.message;
            document.getElementById('modal-waktu').textContent = 'Diterima: ' + data.created_at;

            const waBtn = document.getElementById('modal-btn-wa');
            if (data.whatsapp_url) {
                waBtn.href = data.whatsapp_url;
                waBtn.classList.remove('hidden');
            } else {
                waBtn.classList.add('hidden');
            }

            document.getElementById('modal-btn-email').href = data.mailto_url;

            document.getElementById('modal-baca-pesan').classList.remove('hidden');
            document.getElementById('modal-baca-pesan').classList.add('flex');
        }

        function closeMessageModal() {
            document.getElementById('modal-baca-pesan').classList.add('hidden');
            document.getElementById('modal-baca-pesan').classList.remove('flex');
        }

        document.getElementById('modal-baca-pesan').addEventListener('click', function (e) {
            if (e.target === this) {
                closeMessageModal();
            }
        });
    </script>
@endsection
