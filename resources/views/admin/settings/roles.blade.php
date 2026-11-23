@extends('layouts.admin')

@section('title', 'Pengaturan · Peran & Hak Akses')

@section('content')
    <x-admin.page-header title="Pengaturan" subtitle="Kelola profil akun, pengguna panel admin, serta peran dan hak akses.">
        <button type="button" onclick="document.getElementById('modal-create-role').showModal()" class="btn btn-primary">
            <x-icon name="plus" class="h-4 w-4" />Tambah Peran Baru
        </button>
    </x-admin.page-header>
    @include('admin.settings._tabs')

    <div class="card animate-fade-up overflow-hidden">
        <x-admin.toolbar target="#tabel-peran" placeholder="Cari nama peran..." />

        <div class="overflow-x-auto">
            <table id="tabel-peran" class="data-table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">NO</th>
                        <th>NAMA PERAN</th>
                        <th>HAK AKSES</th>
                        <th>PENGGUNA</th>
                        <th class="w-32 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $idx => $role)
                        <tr>
                            <td class="text-center font-medium text-muted">{{ $idx + 1 }}</td>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="font-bold text-ink">{{ $role->name }}</span>
                                    @if ($role->is_system)
                                        <span class="badge badge-brand text-[10px]">Sistem</span>
                                    @endif
                                </div>
                                @if (!empty($role->description))
                                    <p class="text-xs text-muted mt-0.5">{{ $role->description }}</p>
                                @endif
                            </td>
                            <td>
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
                            <td>
                                <span class="text-sm font-semibold text-ink">{{ $role->users_count }}</span>
                                <span class="text-xs text-muted">pengguna</span>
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
        <x-admin.empty-state data-table-empty="#tabel-peran" class="hidden" icon="search" title="Tidak ada hasil" text="Coba kata kunci pencarian peran yang lain." />
    </div>

    {{-- Modals Detail & Edit untuk Setiap Peran --}}
    @foreach ($roles as $role)
        {{-- Modal Detail Peran --}}
        <dialog id="modal-detail-role-{{ $role->id }}" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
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
                                <div class="grid gap-2 sm:grid-cols-2">
                                    @foreach ($groupPermissions as $permKey => $permLabel)
                                        @php
                                            $isAllowed = $role->hasPermission($permKey);
                                        @endphp
                                        <div class="flex items-center gap-2 text-xs">
                                            @if ($isAllowed)
                                                <span class="flex h-4 w-4 items-center justify-center rounded-full bg-success/15 text-success">
                                                    <x-icon name="check-circle" class="h-3 w-3" />
                                                </span>
                                                <span class="font-medium text-ink">{{ $permLabel }} <code class="text-[10px] text-muted font-mono">({{ $permKey }})</code></span>
                                            @else
                                                <span class="flex h-4 w-4 items-center justify-center rounded-full bg-neutral-200 dark:bg-neutral-800 text-subtle">
                                                    &times;
                                                </span>
                                                <span class="text-muted line-through">{{ $permLabel }}</span>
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

        {{-- Modal Edit Peran (Sesuai Gambar 2) --}}
        <dialog id="modal-edit-role-{{ $role->id }}" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
            <form method="POST" action="{{ route('admin.settings.roles.update', $role->id) }}" class="p-6">
                @csrf
                @method('PUT')
                <div class="flex items-center justify-between border-b border-line pb-4">
                    <h3 class="text-base font-bold text-ink">Edit Role</h3>
                    <button type="button" onclick="document.getElementById('modal-edit-role-{{ $role->id }}').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>
                <div class="mt-5 space-y-4 max-h-[65vh] overflow-y-auto pr-1">
                    <div>
                        <label class="label" for="edit-role-name-{{ $role->id }}">Role Name</label>
                        <input id="edit-role-name-{{ $role->id }}" name="name" type="text" value="{{ $role->name }}" required class="input w-full">
                    </div>
                    <div>
                        <label class="label" for="edit-role-desc-{{ $role->id }}">Deskripsi</label>
                        <input id="edit-role-desc-{{ $role->id }}" name="description" type="text" value="{{ $role->description }}" placeholder="Keterangan fungsi peran ini" class="input w-full">
                    </div>

                    <div class="border-t border-line pt-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                            <div>
                                <label class="label !mb-0 font-bold">Permission:</label>
                                <p class="text-xs text-muted">Pilih hak akses yang diberikan untuk peran ini</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="relative w-48 sm:w-56">
                                    <input type="search" placeholder="Cari permission..." oninput="filterPermissions('modal-edit-role-{{ $role->id }}', this.value)" class="input !py-1 !px-2.5 text-xs w-full">
                                </div>
                                <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink cursor-pointer">
                                    <input type="checkbox" onchange="toggleCheckAll('modal-edit-role-{{ $role->id }}', this.checked)" class="rounded border-line text-brand focus:ring-brand">
                                    Check All
                                </label>
                            </div>
                        </div>

                        <div class="space-y-4 permissions-container">
                            @foreach ($permissionGroups as $groupName => $groupPermissions)
                                <div class="rounded-xl border border-line p-3.5 perm-group">
                                    <div class="flex items-center justify-between mb-2">
                                        <h5 class="text-xs font-bold text-ink">{{ $groupName }}</h5>
                                        <button type="button" onclick="toggleGroupCheck(this)" class="text-[11px] text-brand hover:underline">Pilih semua grup</button>
                                    </div>
                                    <div class="grid gap-2 sm:grid-cols-2">
                                        @foreach ($groupPermissions as $permKey => $permLabel)
                                            @php
                                                $checked = in_array($permKey, $role->permissions ?? [], true) || ($role->slug === 'admin');
                                            @endphp
                                            <label class="perm-item flex items-start gap-2 rounded-lg p-1.5 hover:bg-canvas cursor-pointer text-xs">
                                                <input type="checkbox" name="permissions[]" value="{{ $permKey }}" @checked($checked) class="perm-checkbox mt-0.5 rounded border-line text-brand focus:ring-brand">
                                                <div>
                                                    <span class="font-medium text-ink block perm-title">{{ $permKey }}</span>
                                                    <span class="text-[11px] text-muted block perm-desc">{{ $permLabel }}</span>
                                                </div>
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

    {{-- Modal Create New Role (Sesuai Gambar 2) --}}
    <dialog id="modal-create-role" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
        <form method="POST" action="{{ route('admin.settings.roles.store') }}" class="p-6">
            @csrf
            <div class="flex items-center justify-between border-b border-line pb-4">
                <h3 class="text-base font-bold text-ink">Create New Role</h3>
                <button type="button" onclick="document.getElementById('modal-create-role').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>
            <div class="mt-5 space-y-4 max-h-[65vh] overflow-y-auto pr-1">
                <div>
                    <label class="label" for="new-role-name">Role Name</label>
                    <input id="new-role-name" name="name" type="text" placeholder="Contoh: Supervisor, Uploader, Sales" required class="input w-full">
                </div>
                <div>
                    <label class="label" for="new-role-desc">Deskripsi</label>
                    <input id="new-role-desc" name="description" type="text" placeholder="Keterangan singkat fungsi peran ini" class="input w-full">
                </div>

                <div class="border-t border-line pt-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                        <div>
                            <label class="label !mb-0 font-bold">Permission:</label>
                            <p class="text-xs text-muted">Pilih hak akses yang akan diberikan</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="relative w-48 sm:w-56">
                                <input type="search" placeholder="Cari permission..." oninput="filterPermissions('modal-create-role', this.value)" class="input !py-1 !px-2.5 text-xs w-full">
                            </div>
                            <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink cursor-pointer">
                                <input type="checkbox" onchange="toggleCheckAll('modal-create-role', this.checked)" class="rounded border-line text-brand focus:ring-brand">
                                Check All
                            </label>
                        </div>
                    </div>

                    <div class="space-y-4 permissions-container">
                        @foreach ($permissionGroups as $groupName => $groupPermissions)
                            <div class="rounded-xl border border-line p-3.5 perm-group">
                                <div class="flex items-center justify-between mb-2">
                                    <h5 class="text-xs font-bold text-ink">{{ $groupName }}</h5>
                                    <button type="button" onclick="toggleGroupCheck(this)" class="text-[11px] text-brand hover:underline">Pilih semua grup</button>
                                </div>
                                <div class="grid gap-2 sm:grid-cols-2">
                                    @foreach ($groupPermissions as $permKey => $permLabel)
                                        <label class="perm-item flex items-start gap-2 rounded-lg p-1.5 hover:bg-canvas cursor-pointer text-xs">
                                            <input type="checkbox" name="permissions[]" value="{{ $permKey }}" class="perm-checkbox mt-0.5 rounded border-line text-brand focus:ring-brand">
                                            <div>
                                                <span class="font-medium text-ink block perm-title">{{ $permKey }}</span>
                                                <span class="text-[11px] text-muted block perm-desc">{{ $permLabel }}</span>
                                            </div>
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
            function filterPermissions(modalId, query) {
                const modal = document.getElementById(modalId);
                if (!modal) return;
                const q = query.toLowerCase().trim();
                const items = modal.querySelectorAll('.perm-item');
                items.forEach(el => {
                    const title = el.querySelector('.perm-title')?.textContent.toLowerCase() || '';
                    const desc = el.querySelector('.perm-desc')?.textContent.toLowerCase() || '';
                    if (!q || title.includes(q) || desc.includes(q)) {
                        el.style.display = '';
                    } else {
                        el.style.display = 'none';
                    }
                });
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
            }

            function toggleGroupCheck(btn) {
                const group = btn.closest('.perm-group');
                if (!group) return;
                const checkboxes = group.querySelectorAll('.perm-checkbox');
                const anyUnchecked = Array.from(checkboxes).some(cb => !cb.checked);
                checkboxes.forEach(cb => cb.checked = anyUnchecked);
            }
        </script>
    @endpush
@endsection
