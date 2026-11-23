@extends('layouts.admin')

@section('title', 'Pengaturan · Profil')

@section('content')
    <x-admin.page-header title="Pengaturan" subtitle="Kelola profil akun, pengguna panel admin, serta peran dan hak akses." />
    @include('admin.settings._tabs')

    @php
        $user = auth()->user();
        $name = $user?->name ?? 'Administrator';
        $email = $user?->email ?? 'admin@venyou.test';
        $phone = $user?->phone ?? '';
        $role = $user?->role ?? 'admin';
        $avatarUrl = $user?->avatarUrl();
        $initials = collect(preg_split('/\s+/', trim($name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    @endphp

    <section class="card animate-fade-up">
            <div class="card-header border-b border-line pb-4">
                <div>
                    <h3 class="card-title text-base font-bold text-ink">Informasi Profil Pengelola</h3>
                    <p class="card-subtitle text-xs text-muted">Perbarui foto, identitas diri, dan keamanan akun administrator Anda.</p>
                </div>
            </div>

            <form action="{{ route('admin.settings.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 p-6">
                @csrf

                {{-- Area Upload Foto Profil --}}
                <div class="rounded-2xl border border-line bg-canvas/40 p-5">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5">
                        <div class="relative shrink-0">
                            @if ($avatarUrl)
                                <img id="avatar-preview-img" src="{{ $avatarUrl }}" alt="{{ $name }}" class="h-24 w-24 rounded-full object-cover ring-4 ring-surface shadow-md">
                                <span id="avatar-fallback-initial" class="hidden flex h-24 w-24 items-center justify-center rounded-full bg-brand text-2xl font-bold text-brand-ink ring-4 ring-surface shadow-md">
                                    {{ $initials ?: 'A' }}
                                </span>
                            @else
                                <img id="avatar-preview-img" src="" alt="{{ $name }}" class="hidden h-24 w-24 rounded-full object-cover ring-4 ring-surface shadow-md">
                                <span id="avatar-fallback-initial" class="flex h-24 w-24 items-center justify-center rounded-full bg-brand text-2xl font-bold text-brand-ink ring-4 ring-surface shadow-md">
                                    {{ $initials ?: 'A' }}
                                </span>
                            @endif
                        </div>

                        <div class="flex-1 text-center sm:text-left space-y-2">
                            <div>
                                <h4 class="text-sm font-bold text-ink">Foto Profil</h4>
                                <p class="text-xs text-muted mt-0.5">Format file yang didukung: JPG, PNG, atau WEBP. Ukuran maksimal 2MB.</p>
                            </div>

                            <input type="file" id="avatar-input" name="avatar" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="previewAvatar(event)">
                            <input type="hidden" id="remove-avatar-input" name="remove_avatar" value="0">

                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 pt-1">
                                <button type="button" onclick="document.getElementById('avatar-input').click()" class="btn btn-secondary btn-sm">
                                    <x-icon name="upload" class="h-4 w-4" />Unggah Foto Baru
                                </button>
                                <button type="button" id="btn-remove-avatar" onclick="removeAvatarPhoto()" class="btn btn-ghost btn-sm text-danger hover:bg-danger/10 @if (!$avatarUrl) hidden @endif">
                                    <x-icon name="trash" class="h-4 w-4" />Hapus Foto
                                </button>
                            </div>
                            @error('avatar')
                                <p class="text-xs text-danger font-medium mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Informasi Dasar --}}
                <div class="space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-muted">Data Diri & Kontak</h4>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="name">Nama Lengkap</label>
                            <input id="name" name="name" type="text" class="input w-full text-sm @error('name') !border-danger @enderror" value="{{ old('name', $name) }}" required>
                            @error('name')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="email">Alamat Email</label>
                            <input id="email" name="email" type="email" class="input w-full text-sm @error('email') !border-danger @enderror" value="{{ old('email', $email) }}" required>
                            @error('email')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="phone">Nomor Telepon / WhatsApp</label>
                            <input id="phone" name="phone" type="text" class="input w-full text-sm @error('phone') !border-danger @enderror" value="{{ old('phone', $phone) }}" placeholder="08xxxxxxxxxx">
                            @error('phone')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="peran">Peran Sistem</label>
                            <div class="flex items-center gap-2">
                                <input id="peran" class="input w-full bg-canvas/70 cursor-not-allowed text-muted text-sm" value="{{ ucfirst($role) }}" readonly disabled>
                                <span class="badge badge-brand shrink-0">Hak Penuh</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Ubah Kata Sandi --}}
                <div class="border-t border-line pt-5 space-y-3">
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-muted">Keamanan Kata Sandi (Opsional)</h4>
                        <p class="text-xs text-muted mt-0.5">Biarkan kosong jika Anda tidak berencana mengganti kata sandi akun.</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="password">Kata Sandi Baru</label>
                            <input id="password" name="password" type="password" placeholder="Minimal 8 karakter" class="input w-full text-sm @error('password') !border-danger @enderror" autocomplete="new-password">
                            @error('password')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi kata sandi baru" class="input w-full text-sm" autocomplete="new-password">
                        </div>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex items-center justify-end gap-3 border-t border-line pt-5">
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="check" class="h-4 w-4" />Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

    @push('scripts')
        <script>
            function previewAvatar(event) {
                const input = event.target;
                if (!input.files || !input.files[0]) return;

                const file = input.files[0];
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file foto maksimal adalah 2MB.');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById('avatar-preview-img');
                    const initial = document.getElementById('avatar-fallback-initial');
                    const btnRemove = document.getElementById('btn-remove-avatar');
                    const removeInput = document.getElementById('remove-avatar-input');

                    if (img) {
                        img.src = e.target.result;
                        img.classList.remove('hidden');
                    }
                    if (initial) {
                        initial.classList.add('hidden');
                    }
                    if (btnRemove) {
                        btnRemove.classList.remove('hidden');
                    }
                    if (removeInput) {
                        removeInput.value = '0';
                    }
                };
                reader.readAsDataURL(file);
            }

            function removeAvatarPhoto() {
                const img = document.getElementById('avatar-preview-img');
                const initial = document.getElementById('avatar-fallback-initial');
                const fileInput = document.getElementById('avatar-input');
                const removeInput = document.getElementById('remove-avatar-input');
                const btnRemove = document.getElementById('btn-remove-avatar');

                if (fileInput) fileInput.value = '';
                if (removeInput) removeInput.value = '1';
                if (img) {
                    img.src = '';
                    img.classList.add('hidden');
                }
                if (initial) {
                    initial.classList.remove('hidden');
                }
                if (btnRemove) {
                    btnRemove.classList.add('hidden');
                }
            }
        </script>
    @endpush
@endsection
