@extends('layouts.admin')

@section('title', 'Pengaturan · Pengguna')

@section('content')
    <x-admin.page-header title="Pengaturan" subtitle="Kelola profil akun, pengguna panel admin, serta peran dan hak akses.">
        <button type="button" class="btn btn-primary" onclick="document.getElementById('modal-tambah-user').showModal()">
            <x-icon name="plus" class="h-4 w-4" />Tambah Pengguna
        </button>
    </x-admin.page-header>
    @include('admin.settings._tabs')

    {{-- Floating / Sticky Batch Actions Bar --}}
    <div id="user-bulk-bar" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-40 items-center gap-3 bg-surface border border-line shadow-2xl px-5 py-3 rounded-2xl animate-slide-up">
        <span class="text-xs font-bold text-ink whitespace-nowrap">
            <span id="user-bulk-count" class="tabular text-brand">0</span> pengguna dipilih
        </span>
        <span class="h-4 w-px bg-line"></span>
        <form method="POST" action="{{ route('admin.settings.users.bulk') }}" id="form-user-bulk-action" class="inline-flex items-center gap-2">
            @csrf
            <div id="user-bulk-inputs-container"></div>
            <button type="submit" name="action" value="activate" class="btn btn-secondary !py-1 !px-2.5 text-xs text-success hover:bg-success/10">
                <x-icon name="check-circle" class="h-3.5 w-3.5" />Aktifkan
            </button>
            <button type="submit" name="action" value="deactivate" class="btn btn-secondary !py-1 !px-2.5 text-xs text-warning hover:bg-warning/10">
                <x-icon name="alert" class="h-3.5 w-3.5" />Nonaktifkan
            </button>
            <button type="submit" name="action" value="delete" data-confirm="Apakah Anda yakin ingin menghapus pengguna yang dipilih? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus Pengguna Terpilih" class="btn btn-secondary !py-1 !px-2.5 text-xs text-danger hover:bg-danger/10">
                <x-icon name="trash" class="h-3.5 w-3.5" />Hapus
            </button>
        </form>
    </div>

    @if (count($rows))
        <div class="card animate-fade-up overflow-hidden">
            <x-admin.toolbar target="#tabel-pengguna" placeholder="Cari nama atau email..." :statuses="['active' => 'Aktif', 'inactive' => 'Nonaktif']" />

            <div class="overflow-x-auto">
                <table id="tabel-pengguna" class="data-table">
                    <thead>
                        <tr>
                            <th class="w-10 text-center" data-sortable="false">
                                <input type="checkbox" id="check-all-users" onchange="toggleSelectAllUsers(this.checked)" class="rounded border-line text-brand focus:ring-brand" title="Pilih Semua">
                            </th>
                            <th>Pengguna</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Peran</th>
                            <th>Terakhir aktif</th>
                            <th>Status</th>
                            <th class="w-32 text-center" data-sortable="false">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $u)
                            <tr data-status="{{ $u['status'] }}">
                                <td class="text-center">
                                    @if (!empty($u['id']) && auth()->id() !== $u['id'])
                                        <input type="checkbox" class="user-select-checkbox rounded border-line text-brand focus:ring-brand" value="{{ $u['id'] }}" onchange="handleUserSelectChange(this)">
                                    @else
                                        <input type="checkbox" disabled class="rounded border-line text-muted/30 opacity-30 cursor-not-allowed" title="Akun Anda sendiri (tidak dapat dipilih/dihapus massal)">
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        @if (!empty($u['avatar']))
                                            <img src="{{ str_starts_with($u['avatar'], 'http') ? $u['avatar'] : asset('storage/' . $u['avatar']) }}" alt="{{ $u['name'] }}" class="h-8 w-8 shrink-0 rounded-full object-cover ring-1 ring-line">
                                        @else
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand/10 text-xs font-bold text-brand">
                                                {{ mb_strtoupper(mb_substr($u['name'], 0, 1)) }}
                                            </span>
                                        @endif
                                        <span class="whitespace-nowrap font-semibold text-ink">{{ $u['name'] }}</span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap text-xs text-muted font-mono">
                                    {{ $u['email'] ?? '-' }}
                                </td>
                                <td class="whitespace-nowrap text-xs text-muted font-mono">
                                    {{ (!empty($u['phone']) && $u['phone'] !== '-') ? $u['phone'] : '-' }}
                                </td>
                                <td>
                                    @if (!empty($u['id']) && auth()->id() !== $u['id'])
                                        <form method="POST" action="{{ route('admin.settings.users.role', $u['id']) }}" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" onchange="this.form.submit()" class="rounded-lg border border-line bg-surface px-2.5 py-1 text-xs font-semibold text-ink focus:border-brand focus:outline-none transition-colors cursor-pointer" aria-label="Ganti peran pengguna">
                                                @if (!empty($roles) && count($roles))
                                                    @foreach ($roles as $roleItem)
                                                        <option value="{{ $roleItem->slug }}" @selected(($u['raw_role'] ?? '') === $roleItem->slug)>
                                                            {{ $roleItem->name }}
                                                        </option>
                                                    @endforeach
                                                @else
                                                    <option value="customer" @selected(($u['raw_role'] ?? '') === 'customer')>Customer</option>
                                                    <option value="admin" @selected(($u['raw_role'] ?? '') === 'admin')>Admin</option>
                                                @endif
                                            </select>
                                        </form>
                                    @else
                                        <div class="inline-flex items-center gap-2">
                                            <span class="badge {{ $u['raw_role'] === 'admin' ? 'badge-brand' : 'badge-neutral' }}">{{ $u['role'] }}</span>
                                            @if (!empty($u['id']) && auth()->id() === $u['id'])
                                                <span class="text-[11px] font-medium text-muted">(Anda)</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap text-muted">{{ $u['last'] }}</td>
                                <td>
                                    @if (!empty($u['id']) && auth()->id() !== $u['id'])
                                        <form method="POST" action="{{ route('admin.settings.users.status', $u['id']) }}" class="inline-flex items-center">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="rounded-lg border {{ $u['status'] === 'active' ? 'border-success/30 bg-success/5 text-success' : 'border-danger/30 bg-danger/5 text-danger' }} px-2.5 py-1 text-xs font-semibold focus:outline-none transition-colors cursor-pointer" aria-label="Ganti status akun">
                                                <option value="active" @selected($u['status'] === 'active')>Aktif</option>
                                                <option value="inactive" @selected($u['status'] === 'inactive')>Nonaktif</option>
                                            </select>
                                        </form>
                                    @else
                                        <x-admin.status :value="$u['status']" />
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                                        @if (!empty($u['id']))
                                            <button type="button" onclick="document.getElementById('modal-detail-{{ $u['id'] }}').showModal()" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Lihat detail pengguna" aria-label="Detail">
                                                <x-icon name="eye" class="h-4 w-4" />
                                            </button>
                                            <button type="button" onclick="document.getElementById('modal-edit-{{ $u['id'] }}').showModal()" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Edit data pengguna" aria-label="Edit">
                                                <x-icon name="edit" class="h-4 w-4" />
                                            </button>
                                            @if (auth()->id() !== $u['id'])
                                                <form method="POST" action="{{ route('admin.settings.users.destroy', $u['id']) }}" class="inline-block" data-confirm="Apakah Anda yakin ingin menghapus pengguna {{ $u['name'] }}? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus Pengguna">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-ghost btn-icon !h-8 !w-8 text-muted hover:text-danger" title="Hapus pengguna" aria-label="Hapus">
                                                        <x-icon name="trash" class="h-4 w-4" />
                                                    </button>
                                                </form>
                                            @else
                                                <span class="inline-block w-8"></span>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.empty-state data-table-empty="#tabel-pengguna" class="hidden" icon="search" title="Tidak ada hasil" text="Coba kata kunci atau filter status yang lain." />
        </div>

        {{-- Modals Detail & Edit untuk Setiap Pengguna --}}
        @foreach ($rows as $u)
            @if (!empty($u['id']))
                {{-- Modal Detail --}}
                <dialog id="modal-detail-{{ $u['id'] }}" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-lg w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
                    <div class="p-6">
                        <div class="flex items-center justify-between border-b border-line pb-4">
                            <h3 class="text-base font-bold text-ink">Detail Pengguna</h3>
                            <button type="button" onclick="document.getElementById('modal-detail-{{ $u['id'] }}').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                                <x-icon name="close" class="h-4 w-4" />
                            </button>
                        </div>
                        <div class="mt-5 space-y-4">
                            <div class="flex items-center gap-4">
                                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-brand text-lg font-bold text-brand-ink">
                                    {{ mb_strtoupper(mb_substr($u['name'], 0, 1)) }}
                                </span>
                                <div>
                                    <h4 class="font-bold text-ink text-lg">{{ $u['name'] }}</h4>
                                    <p class="text-xs text-muted">{{ $u['email'] }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 rounded-xl border border-line bg-canvas p-4 text-xs">
                                <div>
                                    <span class="text-muted block">Nomor Telepon</span>
                                    <span class="font-semibold text-ink mt-0.5 block">{{ $u['phone'] }}</span>
                                </div>
                                <div>
                                    <span class="text-muted block">Peran (Role)</span>
                                    <span class="font-semibold text-ink mt-0.5 block">{{ $u['role'] }}</span>
                                </div>
                                <div>
                                    <span class="text-muted block">Status Akun</span>
                                    <span class="font-semibold mt-0.5 block {{ $u['status'] === 'active' ? 'text-success' : 'text-danger' }}">
                                        {{ $u['status'] === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-muted block">Total Reservasi</span>
                                    <span class="font-semibold text-ink mt-0.5 block">{{ $u['bookings_count'] ?? 0 }} pesanan</span>
                                </div>
                                <div class="col-span-2">
                                    <span class="text-muted block">Bergabung Sejak</span>
                                    <span class="font-semibold text-ink mt-0.5 block">{{ $u['joined'] ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                            <button type="button" onclick="document.getElementById('modal-detail-{{ $u['id'] }}').close()" class="btn btn-secondary">Tutup</button>
                        </div>
                    </div>
                </dialog>

                {{-- Modal Edit --}}
                <dialog id="modal-edit-{{ $u['id'] }}" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-lg w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
                    <form method="POST" action="{{ route('admin.settings.users.update', $u['id']) }}" class="p-6">
                        @csrf
                        @method('PUT')
                        <div class="flex items-center justify-between border-b border-line pb-4">
                            <h3 class="text-base font-bold text-ink">Edit Pengguna</h3>
                            <button type="button" onclick="document.getElementById('modal-edit-{{ $u['id'] }}').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                                <x-icon name="close" class="h-4 w-4" />
                            </button>
                        </div>
                        <div class="mt-5 space-y-4">
                            <div>
                                <label class="label" for="edit-name-{{ $u['id'] }}">Nama Lengkap</label>
                                <input id="edit-name-{{ $u['id'] }}" name="name" type="text" value="{{ $u['name'] }}" required class="input w-full">
                            </div>
                            <div>
                                <label class="label" for="edit-email-{{ $u['id'] }}">Alamat Email</label>
                                <input id="edit-email-{{ $u['id'] }}" name="email" type="email" value="{{ $u['email'] }}" required class="input w-full">
                            </div>
                            <div>
                                <label class="label" for="edit-phone-{{ $u['id'] }}">Nomor Telepon / WhatsApp</label>
                                <input id="edit-phone-{{ $u['id'] }}" name="phone" type="text" value="{{ $u['phone'] !== '-' ? $u['phone'] : '' }}" placeholder="08xxxxxxxxxx" class="input w-full">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="label" for="edit-role-{{ $u['id'] }}">Peran (Role)</label>
                                    @if (auth()->id() === $u['id'])
                                        <input class="input w-full bg-canvas/70 cursor-not-allowed text-muted" value="{{ $u['role'] }}" disabled>
                                        <input type="hidden" name="role" value="{{ $u['raw_role'] }}">
                                    @else
                                        <select id="edit-role-{{ $u['id'] }}" name="role" required class="input w-full">
                                            @if (!empty($roles) && count($roles))
                                                @foreach ($roles as $roleItem)
                                                    <option value="{{ $roleItem->slug }}" @selected(($u['raw_role'] ?? '') === $roleItem->slug)>
                                                        {{ $roleItem->name }}
                                                    </option>
                                                @endforeach
                                            @else
                                                <option value="customer" @selected(($u['raw_role'] ?? '') === 'customer')>Customer</option>
                                                <option value="admin" @selected(($u['raw_role'] ?? '') === 'admin')>Admin</option>
                                            @endif
                                        </select>
                                    @endif
                                </div>
                                <div>
                                    <label class="label" for="edit-status-{{ $u['id'] }}">Status Akun</label>
                                    @if (auth()->id() === $u['id'])
                                        <input class="input w-full bg-canvas/70 cursor-not-allowed text-muted" value="Aktif" disabled>
                                        <input type="hidden" name="status" value="active">
                                    @else
                                        <select id="edit-status-{{ $u['id'] }}" name="status" required class="input w-full">
                                            <option value="active" @selected($u['status'] === 'active')>Aktif</option>
                                            <option value="inactive" @selected($u['status'] === 'inactive')>Nonaktif</option>
                                        </select>
                                    @endif
                                </div>
                            </div>
                            <div class="border-t border-line pt-3">
                                <label class="label" for="edit-password-{{ $u['id'] }}">Ganti Kata Sandi (Opsional)</label>
                                <input id="edit-password-{{ $u['id'] }}" name="password" type="password" placeholder="Kosongkan jika tidak diubah" class="input w-full">
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                            <button type="button" onclick="document.getElementById('modal-edit-{{ $u['id'] }}').close()" class="btn btn-secondary">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </dialog>
            @endif
        @endforeach

        {{-- Modal Tambah Pengguna Baru --}}
        <dialog id="modal-tambah-user" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-lg w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
            <form method="POST" action="{{ route('admin.settings.users.store') }}" class="p-6">
                @csrf
                <div class="flex items-center justify-between border-b border-line pb-4">
                    <h3 class="text-base font-bold text-ink">Tambah Pengguna Baru</h3>
                    <button type="button" onclick="document.getElementById('modal-tambah-user').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>
                <div class="mt-5 space-y-4">
                    <div>
                        <label class="label" for="new-name">Nama Lengkap</label>
                        <input id="new-name" name="name" type="text" placeholder="Masukkan nama pengguna" required class="input w-full">
                    </div>
                    <div>
                        <label class="label" for="new-email">Alamat Email</label>
                        <input id="new-email" name="email" type="email" placeholder="user@contoh.com" required class="input w-full">
                    </div>
                    <div>
                        <label class="label" for="new-phone">Nomor Telepon / WhatsApp</label>
                        <input id="new-phone" name="phone" type="text" placeholder="08xxxxxxxxxx" class="input w-full">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="label" for="new-role">Peran (Role)</label>
                            <select id="new-role" name="role" required class="input w-full">
                                @if (!empty($roles) && count($roles))
                                    @foreach ($roles as $roleItem)
                                        <option value="{{ $roleItem->slug }}">{{ $roleItem->name }}</option>
                                    @endforeach
                                @else
                                    <option value="customer">Customer</option>
                                    <option value="admin">Admin</option>
                                @endif
                            </select>
                        </div>
                        <div>
                            <label class="label" for="new-status">Status Akun</label>
                            <select id="new-status" name="status" required class="input w-full">
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="label" for="new-password">Kata Sandi</label>
                        <input id="new-password" name="password" type="password" placeholder="Minimal 6 karakter" required class="input w-full">
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                    <button type="button" onclick="document.getElementById('modal-tambah-user').close()" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Pengguna</button>
                </div>
            </form>
        </dialog>
    @else
        <div class="card animate-fade-up">
            <x-admin.empty-state icon="users" title="Belum ada pengguna panel"
                                 text="Admin dan staf yang diberi akses ke panel ini akan terdaftar di sini." />
        </div>
    @endif

    @push('scripts')
        <script>
            function handleUserSelectChange(checkbox) {
                const tr = checkbox.closest('tr');
                if (tr) {
                    tr.classList.toggle('row-selected', checkbox.checked);
                }
                const allCheckboxes = Array.from(document.querySelectorAll('.user-select-checkbox'));
                const master = document.getElementById('check-all-users');
                if (master && allCheckboxes.length > 0) {
                    master.checked = allCheckboxes.every(cb => cb.checked);
                    master.indeterminate = !master.checked && allCheckboxes.some(cb => cb.checked);
                }
                updateUserBulkBar();
            }

            function toggleSelectAllUsers(checked) {
                const checkboxes = document.querySelectorAll('.user-select-checkbox');
                checkboxes.forEach(cb => {
                    cb.checked = checked;
                    const tr = cb.closest('tr');
                    if (tr) {
                        tr.classList.toggle('row-selected', checked);
                    }
                });
                updateUserBulkBar();
            }

            function updateUserBulkBar() {
                const checked = Array.from(document.querySelectorAll('.user-select-checkbox:checked'));
                const bulkBar = document.getElementById('user-bulk-bar');
                const countSpan = document.getElementById('user-bulk-count');
                const container = document.getElementById('user-bulk-inputs-container');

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
    @endpush
@endsection
