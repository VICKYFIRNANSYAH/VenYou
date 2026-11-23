@extends('layouts.admin')

@section('title', 'Pengaturan · Peran & Hak Akses')

@section('content')
    <x-admin.page-header title="Pengaturan" subtitle="Kelola profil akun, pengguna panel admin, serta peran dan hak akses.">
        <div class="flex items-center gap-2">
            <button type="button" onclick="document.getElementById('modal-duplicate-role').showModal()" class="btn btn-secondary">
                <x-icon name="copy" class="h-4 w-4" />Duplicate Role
            </button>
            <button type="button" onclick="document.getElementById('modal-create-role').showModal()" class="btn btn-primary">
                <x-icon name="plus" class="h-4 w-4" />Create New Role
            </button>
        </div>
    </x-admin.page-header>
    @include('admin.settings._tabs')

    <div class="card animate-fade-up overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 border-b border-line bg-canvas/30">
            <div class="flex items-center gap-2">
                <select id="roles-per-page" onchange="changeRolesPageSize(this.value)" class="input !py-1.5 !px-2.5 text-xs">
                    <option value="10">Show 10 rows</option>
                    <option value="25">Show 25 rows</option>
                    <option value="50">Show 50 rows</option>
                    <option value="all">Show all rows</option>
                </select>
                <div class="relative">
                    <button type="button" onclick="toggleColumnMenu()" class="btn btn-secondary !py-1.5 !px-2.5 text-xs">
                        Hide/Show <x-icon name="chevron-down" class="h-3 w-3" />
                    </button>
                    <div id="column-menu" class="hidden absolute left-0 mt-1 w-44 rounded-xl border border-line bg-surface p-2 shadow-lg z-20 text-xs space-y-1">
                        <label class="flex items-center gap-2 px-2 py-1 rounded hover:bg-canvas cursor-pointer">
                            <input type="checkbox" checked onchange="toggleTableCol(2, this.checked)" class="rounded border-line text-brand"> Hak Akses
                        </label>
                        <label class="flex items-center gap-2 px-2 py-1 rounded hover:bg-canvas cursor-pointer">
                            <input type="checkbox" checked onchange="toggleTableCol(3, this.checked)" class="rounded border-line text-brand"> Pengguna
                        </label>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs text-muted font-medium">Search:</span>
                <div class="relative w-full sm:w-64">
                    <input type="search" id="search-roles-table" oninput="filterRolesTable(this.value)" placeholder="Cari nama peran..." class="input w-full !py-1.5 !px-3 text-xs">
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table id="tabel-peran" class="data-table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">NO</th>
                        <th>NAME</th>
                        <th class="col-hak-akses">HAK AKSES</th>
                        <th class="col-pengguna">PENGGUNA</th>
                        <th class="w-32 text-center">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $idx => $role)
                        <tr class="role-row">
                            <td class="text-center font-medium text-muted">{{ $idx + 1 }}</td>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="font-bold text-ink role-name-text">{{ $role->name }}</span>
                                    @if ($role->is_system)
                                        <span class="badge badge-brand text-[10px]">Sistem</span>
                                    @endif
                                </div>
                                @if (!empty($role->description))
                                    <p class="text-xs text-muted mt-0.5">{{ $role->description }}</p>
                                @endif
                            </td>
                            <td class="col-hak-akses">
                                @php
                                    $permCount = count($role->permissions ?? []);
                                @endphp
                                @if ($role->slug === 'admin')
                                    <span class="badge badge-brand font-semibold">Semua Akses (Penuh)</span>
                                @elseif ($permCount > 0)
                                    <span class="badge badge-neutral font-semibold">{{ $permCount }} Hak Akses</span>
                                @else
                                    <span class="text-xs text-subtle">Tidak ada akses admin</span>
                                @endif
                            </td>
                            <td class="col-pengguna">
                                <span class="tabular font-semibold text-ink">{{ $role->users_count }}</span>
                            </td>
                            <td class="text-center">
                                <div class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                                    <button type="button" onclick="document.getElementById('modal-detail-role-{{ $role->id }}').showModal()" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Lihat detail peran" aria-label="Detail">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </button>
                                    <button type="button" onclick="document.getElementById('modal-edit-role-{{ $role->id }}').showModal()" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Edit hak akses peran" aria-label="Edit">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </button>
                                    @if (!$role->is_system && !in_array($role->slug, ['admin', 'customer']))
                                        <form method="POST" action="{{ route('admin.settings.roles.destroy', $role->id) }}" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peran {{ $role->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost btn-icon !h-8 !w-8 text-muted hover:text-danger" title="Hapus peran" aria-label="Hapus">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-block w-8"></span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div id="roles-empty-state" class="hidden p-8 text-center">
            <x-admin.empty-state icon="search" title="Tidak ada hasil" text="Coba kata kunci pencarian peran yang lain." />
        </div>
    </div>

    {{-- Modal Duplicate Role --}}
    <dialog id="modal-duplicate-role" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-lg w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
        <form method="POST" action="{{ route('admin.settings.roles.duplicate') }}" class="p-6">
            @csrf
            <div class="flex items-center justify-between border-b border-line pb-4">
                <h3 class="text-base font-bold text-ink">Duplicate Role</h3>
                <button type="button" onclick="document.getElementById('modal-duplicate-role').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>
            <div class="mt-4 space-y-4">
                <div>
                    <label class="label text-sm font-medium text-ink" for="dup-source-role">Salin Dari Peran</label>
                    <select id="dup-source-role" name="source_role_id" required class="input w-full text-sm">
                        @foreach ($roles as $r)
                            <option value="{{ $r->id }}">{{ $r->name }} ({{ count($r->permissions ?? []) }} akses)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label text-sm font-medium text-ink" for="dup-role-name">Nama Peran Baru</label>
                    <input id="dup-role-name" name="name" type="text" placeholder="Contoh: Admin Operasional 2" required class="input w-full text-sm">
                </div>
                <div>
                    <label class="label text-sm font-medium text-ink" for="dup-role-desc">Deskripsi (Opsional)</label>
                    <input id="dup-role-desc" name="description" type="text" placeholder="Keterangan singkat peran baru ini" class="input w-full text-sm">
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                <button type="button" onclick="document.getElementById('modal-duplicate-role').close()" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Duplicate Role</button>
            </div>
        </form>
    </dialog>

    {{-- Modals Detail & Edit untuk Setiap Peran --}}
    @foreach ($roles as $role)
        {{-- Modal Detail Peran --}}
        <dialog id="modal-detail-role-{{ $role->id }}" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
            <div class="p-6">
                <div class="flex items-center justify-between border-b border-line pb-4">
                    <div>
                        <h3 class="text-base font-bold text-ink">Detail Peran & Hak Akses</h3>
                        <p class="text-xs text-muted">{{ $role->name }} ({{ $role->slug }})</p>
                    </div>
                    <button type="button" onclick="document.getElementById('modal-detail-role-{{ $role->id }}').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>
                <div class="mt-4 space-y-4 max-h-[65vh] overflow-y-auto pr-1">
                    @if (!empty($role->description))
                        <div class="rounded-xl border border-line bg-canvas p-3.5 text-xs text-muted">
                            <span class="font-semibold text-ink">Deskripsi:</span> {{ $role->description }}
                        </div>
                    @endif

                    <div class="space-y-4">
                        @foreach ($permissionGroups as $groupName => $groupPermissions)
                            <div class="rounded-xl border border-line p-4">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-muted mb-2.5">{{ $groupName }}</h4>
                                <div class="grid gap-2 grid-cols-2 sm:grid-cols-3">
                                    @foreach ($groupPermissions as $permKey => $permLabel)
                                        @php
                                            $isAllowed = $role->hasPermission($permKey);
                                        @endphp
                                        <div class="flex items-center gap-2 text-xs">
                                            @if ($isAllowed)
                                                <span class="flex h-4 w-4 items-center justify-center rounded-full bg-success/15 text-success">
                                                    <x-icon name="check-circle" class="h-3 w-3" />
                                                </span>
                                                <span class="font-mono text-ink text-[11px]">{{ $permKey }}</span>
                                            @else
                                                <span class="flex h-4 w-4 items-center justify-center rounded-full bg-neutral-200 dark:bg-neutral-800 text-subtle">
                                                    &times;
                                                </span>
                                                <span class="text-muted line-through font-mono text-[11px]">{{ $permKey }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                    <button type="button" onclick="document.getElementById('modal-detail-role-{{ $role->id }}').close()" class="btn btn-secondary">Tutup</button>
                </div>
            </div>
        </dialog>

        {{-- Modal Edit Peran (Sesuai Desain Edit Role) --}}
        <dialog id="modal-edit-role-{{ $role->id }}" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
            <form method="POST" action="{{ route('admin.settings.roles.update', $role->id) }}" class="p-6">
                @csrf
                @method('PUT')
                <div class="flex items-center justify-between border-b border-line pb-4">
                    <h3 class="text-base font-bold text-ink">Edit Role</h3>
                    <button type="button" onclick="document.getElementById('modal-edit-role-{{ $role->id }}').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>
                <div class="mt-4 space-y-4">
                    <div>
                        <label class="label text-sm font-medium text-ink" for="edit-role-name-{{ $role->id }}">Role Name</label>
                        <input id="edit-role-name-{{ $role->id }}" name="name" type="text" value="{{ $role->name }}" required class="input w-full text-sm">
                    </div>

                    <div>
                        <label class="label text-sm font-bold text-ink !mb-1.5">Permission:</label>
                        <div class="relative w-full mb-3">
                            <input type="search" placeholder="Cari permission..." oninput="filterPermissions('modal-edit-role-{{ $role->id }}', this.value)" class="input w-full text-xs sm:text-sm !pl-9">
                            <x-icon name="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted pointer-events-none" />
                        </div>
                        <div class="flex items-center justify-between py-1 mb-2">
                            <label class="inline-flex items-center gap-2 text-xs text-muted cursor-default">
                                <input type="checkbox" disabled class="rounded border-line text-muted"> Nexus only
                            </label>
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-ink cursor-pointer">
                                <input type="checkbox" onchange="toggleCheckAll('modal-edit-role-{{ $role->id }}', this.checked)" class="check-all-box rounded border-line text-brand focus:ring-brand"> Check All
                            </label>
                        </div>

                        {{-- Kotak Daftar Permission Terstruktur --}}
                        <div class="max-h-72 overflow-y-auto rounded-lg border border-line bg-canvas/30 p-4 space-y-4 permissions-container">
                            @foreach ($permissionGroups as $groupName => $groupPermissions)
                                <div class="perm-group border-b border-line/50 pb-3 last:border-b-0 last:pb-0">
                                    <label class="flex items-center gap-2 font-bold text-xs sm:text-sm text-ink cursor-pointer mb-2.5">
                                        <input type="checkbox" onchange="toggleGroupCheck(this)" class="group-master-checkbox rounded border-line text-brand focus:ring-brand">
                                        <span>{{ $groupName }}</span>
                                    </label>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-y-2 gap-x-3 pl-6">
                                        @foreach ($groupPermissions as $permKey => $permLabel)
                                            @php
                                                $checked = in_array($permKey, $role->permissions ?? [], true) || ($role->slug === 'admin');
                                            @endphp
                                            <label class="perm-item inline-flex items-center gap-1.5 text-xs text-ink cursor-pointer hover:text-brand" title="{{ $permLabel }}">
                                                <input type="checkbox" name="permissions[]" value="{{ $permKey }}" @checked($checked) onchange="syncGroupState(this)" class="perm-checkbox rounded border-line text-brand focus:ring-brand">
                                                <span class="perm-title text-[11px] font-mono">{{ $permKey }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                    <button type="button" onclick="document.getElementById('modal-edit-role-{{ $role->id }}').close()" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Role</button>
                </div>
            </form>
        </dialog>
    @endforeach

    {{-- Modal Create New Role --}}
    <dialog id="modal-create-role" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
        <form method="POST" action="{{ route('admin.settings.roles.store') }}" class="p-6">
            @csrf
            <div class="flex items-center justify-between border-b border-line pb-4">
                <h3 class="text-base font-bold text-ink">Create New Role</h3>
                <button type="button" onclick="document.getElementById('modal-create-role').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>
            <div class="mt-4 space-y-4">
                <div>
                    <label class="label text-sm font-medium text-ink" for="new-role-name">Role Name</label>
                    <input id="new-role-name" name="name" type="text" placeholder="Contoh: Supervisor, Uploader, Sales" required class="input w-full text-sm">
                </div>

                <div>
                    <label class="label text-sm font-bold text-ink !mb-1.5">Permission:</label>
                    <div class="relative w-full mb-3">
                        <input type="search" placeholder="Cari permission..." oninput="filterPermissions('modal-create-role', this.value)" class="input w-full text-xs sm:text-sm !pl-9">
                        <x-icon name="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted pointer-events-none" />
                    </div>
                    <div class="flex items-center justify-between py-1 mb-2">
                        <label class="inline-flex items-center gap-2 text-xs text-muted cursor-default">
                            <input type="checkbox" disabled class="rounded border-line text-muted"> Nexus only
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-ink cursor-pointer">
                            <input type="checkbox" onchange="toggleCheckAll('modal-create-role', this.checked)" class="check-all-box rounded border-line text-brand focus:ring-brand"> Check All
                        </label>
                    </div>

                    {{-- Kotak Daftar Permission Terstruktur --}}
                    <div class="max-h-72 overflow-y-auto rounded-lg border border-line bg-canvas/30 p-4 space-y-4 permissions-container">
                        @foreach ($permissionGroups as $groupName => $groupPermissions)
                            <div class="perm-group border-b border-line/50 pb-3 last:border-b-0 last:pb-0">
                                <label class="flex items-center gap-2 font-bold text-xs sm:text-sm text-ink cursor-pointer mb-2.5">
                                    <input type="checkbox" onchange="toggleGroupCheck(this)" class="group-master-checkbox rounded border-line text-brand focus:ring-brand">
                                    <span>{{ $groupName }}</span>
                                </label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-y-2 gap-x-3 pl-6">
                                    @foreach ($groupPermissions as $permKey => $permLabel)
                                        <label class="perm-item inline-flex items-center gap-1.5 text-xs text-ink cursor-pointer hover:text-brand" title="{{ $permLabel }}">
                                            <input type="checkbox" name="permissions[]" value="{{ $permKey }}" onchange="syncGroupState(this)" class="perm-checkbox rounded border-line text-brand focus:ring-brand">
                                            <span class="perm-title text-[11px] font-mono">{{ $permKey }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                <button type="button" onclick="document.getElementById('modal-create-role').close()" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Create Role</button>
            </div>
        </form>
    </dialog>

    @push('scripts')
        <script>
            // Inisialisasi checkbox status saat dialog dibuka
            function initModalGroupCheckboxes(modal) {
                if (!modal) return;
                const groups = modal.querySelectorAll('.perm-group');
                let allChecked = true;
                let anyChecked = false;

                groups.forEach(group => {
                    const master = group.querySelector('.group-master-checkbox');
                    const checkboxes = group.querySelectorAll('.perm-checkbox');
                    if (!master || checkboxes.length === 0) return;

                    const total = checkboxes.length;
                    const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;

                    if (checkedCount === total) {
                        master.checked = true;
                        master.indeterminate = false;
                        anyChecked = true;
                    } else if (checkedCount > 0) {
                        master.checked = false;
                        master.indeterminate = true;
                        allChecked = false;
                        anyChecked = true;
                    } else {
                        master.checked = false;
                        master.indeterminate = false;
                        allChecked = false;
                    }
                });

                const checkAll = modal.querySelector('.check-all-box');
                if (checkAll) {
                    checkAll.checked = allChecked && anyChecked;
                    checkAll.indeterminate = anyChecked && !allChecked;
                }
            }

            document.querySelectorAll('dialog').forEach(modal => {
                initModalGroupCheckboxes(modal);
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) modal.close();
                });
            });

            function toggleGroupCheck(master) {
                const group = master.closest('.perm-group');
                if (!group) return;
                const checkboxes = group.querySelectorAll('.perm-checkbox');
                checkboxes.forEach(cb => {
                    if (cb.closest('.perm-item').style.display !== 'none') {
                        cb.checked = master.checked;
                    }
                });
                master.indeterminate = false;

                const modal = master.closest('dialog');
                if (modal) syncModalCheckAll(modal);
            }

            function syncGroupState(checkbox) {
                const group = checkbox.closest('.perm-group');
                if (!group) return;
                const master = group.querySelector('.group-master-checkbox');
                const checkboxes = group.querySelectorAll('.perm-checkbox');
                if (!master || checkboxes.length === 0) return;

                const total = checkboxes.length;
                const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;

                if (checkedCount === total) {
                    master.checked = true;
                    master.indeterminate = false;
                } else if (checkedCount > 0) {
                    master.checked = false;
                    master.indeterminate = true;
                } else {
                    master.checked = false;
                    master.indeterminate = false;
                }

                const modal = checkbox.closest('dialog');
                if (modal) syncModalCheckAll(modal);
            }

            function syncModalCheckAll(modal) {
                const checkAll = modal.querySelector('.check-all-box');
                if (!checkAll) return;
                const checkboxes = modal.querySelectorAll('.perm-checkbox');
                const total = checkboxes.length;
                const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;

                if (checkedCount === total && total > 0) {
                    checkAll.checked = true;
                    checkAll.indeterminate = false;
                } else if (checkedCount > 0) {
                    checkAll.checked = false;
                    checkAll.indeterminate = true;
                } else {
                    checkAll.checked = false;
                    checkAll.indeterminate = false;
                }
            }

            function toggleCheckAll(modalId, checked) {
                const modal = document.getElementById(modalId);
                if (!modal) return;
                const checkboxes = modal.querySelectorAll('.perm-checkbox');
                checkboxes.forEach(cb => {
                    if (cb.closest('.perm-item').style.display !== 'none') {
                        cb.checked = checked;
                    }
                });
                const masters = modal.querySelectorAll('.group-master-checkbox');
                masters.forEach(m => {
                    m.checked = checked;
                    m.indeterminate = false;
                });
                const checkAll = modal.querySelector('.check-all-box');
                if (checkAll) {
                    checkAll.checked = checked;
                    checkAll.indeterminate = false;
                }
            }

            function filterPermissions(modalId, query) {
                const modal = document.getElementById(modalId);
                if (!modal) return;
                const q = query.toLowerCase().trim();
                const groups = modal.querySelectorAll('.perm-group');

                groups.forEach(group => {
                    const items = group.querySelectorAll('.perm-item');
                    let groupHasMatch = false;

                    items.forEach(el => {
                        const title = el.querySelector('.perm-title')?.textContent.toLowerCase() || '';
                        const desc = el.getAttribute('title')?.toLowerCase() || '';
                        if (!q || title.includes(q) || desc.includes(q)) {
                            el.style.display = '';
                            groupHasMatch = true;
                        } else {
                            el.style.display = 'none';
                        }
                    });

                    if (!q || groupHasMatch) {
                        group.style.display = '';
                    } else {
                        group.style.display = 'none';
                    }
                });
            }

            // Table Filter & Controls
            function filterRolesTable(query) {
                const q = query.toLowerCase().trim();
                const rows = document.querySelectorAll('#tabel-peran tbody tr.role-row');
                let visibleCount = 0;

                rows.forEach(row => {
                    const text = row.querySelector('.role-name-text')?.textContent.toLowerCase() || '';
                    if (!q || text.includes(q)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                const emptyState = document.getElementById('roles-empty-state');
                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
            }

            function changeRolesPageSize(val) {
                const rows = document.querySelectorAll('#tabel-peran tbody tr.role-row');
                if (val === 'all') {
                    rows.forEach(r => r.style.display = '');
                    return;
                }
                const limit = parseInt(val, 10);
                rows.forEach((r, idx) => {
                    r.style.display = idx < limit ? '' : 'none';
                });
            }

            function toggleColumnMenu() {
                const menu = document.getElementById('column-menu');
                if (menu) menu.classList.toggle('hidden');
            }

            function toggleTableCol(colIdx, show) {
                const table = document.getElementById('tabel-peran');
                if (!table) return;
                const th = table.querySelectorAll('thead th')[colIdx];
                if (th) th.style.display = show ? '' : 'none';
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    const td = row.querySelectorAll('td')[colIdx];
                    if (td) td.style.display = show ? '' : 'none';
                });
            }

            document.addEventListener('click', (e) => {
                const colMenu = document.getElementById('column-menu');
                if (colMenu && !colMenu.contains(e.target) && !e.target.closest('button[onclick*="toggleColumnMenu"]')) {
                    colMenu.classList.add('hidden');
                }
            });
        </script>
    @endpush
@endsection
