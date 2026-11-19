@extends('layouts.app')

@section('title', 'Hubungi Kami - '.config('app.name', 'VenYou'))

@section('content')
    <div class="mx-auto max-w-6xl space-y-10 py-4 sm:py-8">
        {{-- Header Section --}}
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-brand/10 px-3.5 py-1 text-xs font-bold text-brand">
                <x-icon name="mail" class="h-3.5 w-3.5" />
                <span>Pusat Bantuan &amp; Kontak</span>
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-ink">
                Hubungi Tim VenYou
            </h1>
            <p class="text-sm text-muted leading-relaxed">
                Ada pertanyaan seputar booking, kendala pembayaran di lapangan, atau ingin mendaftarkan venue olahraga Anda sebagai mitra? Kami siap membantu.
            </p>
        </div>

        {{-- Flash Success Alert --}}
        @if (session('success'))
            <div class="rounded-2xl bg-emerald-500/10 border border-emerald-500/20 p-4 sm:p-5 flex items-start gap-3.5 text-emerald-700 dark:text-emerald-400">
                <x-icon name="check-circle" class="h-5 w-5 shrink-0 mt-0.5" />
                <div class="space-y-0.5 text-xs sm:text-sm">
                    <p class="font-bold">Pesan Terkirim!</p>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Main Grid: Contact Form & Info Cards --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Kolom Kiri: Formulir Kontak --}}
            <div class="lg:col-span-7 card p-6 sm:p-8 space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-ink">Kirim Pesan</h2>
                    <p class="text-xs text-muted mt-1">
                        Isi formulir di bawah ini dan tim kami akan merespons melalui email atau WhatsApp.
                    </p>
                </div>

                <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="contact-name" class="block text-xs font-bold uppercase tracking-wider text-muted mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               id="contact-name"
                               value="{{ old('name', auth()->user()->name ?? '') }}"
                               placeholder="Contoh: Budi Pratama"
                               class="input text-xs sm:text-sm @error('name') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                               required>
                        @error('name')
                            <p class="mt-1 text-[11px] text-rose-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email & WhatsApp --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-email" class="block text-xs font-bold uppercase tracking-wider text-muted mb-1.5">
                                Alamat Email <span class="text-rose-500">*</span>
                            </label>
                            <input type="email"
                                   name="email"
                                   id="contact-email"
                                   value="{{ old('email', auth()->user()->email ?? '') }}"
                                   placeholder="nama@email.com"
                                   class="input text-xs sm:text-sm @error('email') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                   required>
                            @error('email')
                                <p class="mt-1 text-[11px] text-rose-500 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-phone" class="block text-xs font-bold uppercase tracking-wider text-muted mb-1.5">
                                Nomor WhatsApp / HP
                            </label>
                            <input type="tel"
                                   name="phone"
                                   id="contact-phone"
                                   value="{{ old('phone') }}"
                                   placeholder="081234567890"
                                   class="input text-xs sm:text-sm @error('phone') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror">
                            @error('phone')
                                <p class="mt-1 text-[11px] text-rose-500 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Topik Pertanyaan --}}
                    <div>
                        <label for="contact-topic" class="block text-xs font-bold uppercase tracking-wider text-muted mb-1.5">
                            Topik Pertanyaan <span class="text-rose-500">*</span>
                        </label>
                        <select name="topic"
                                id="contact-topic"
                                class="select text-xs sm:text-sm @error('topic') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                required>
                            <option value="">Pilih topik kebutuhan Anda...</option>
                            <option value="booking" @selected(old('topic') === 'booking')>Pertanyaan Booking &amp; Slot Jam</option>
                            <option value="payment" @selected(old('topic') === 'payment')>Kendala Pembayaran / Bukti QRIS</option>
                            <option value="partnership" @selected(old('topic') === 'partnership')>Kemitraan Pemilik Venue Olahraga</option>
                            <option value="general" @selected(old('topic', 'general') === 'general')>Pertanyaan Umum / Saran Fitur</option>
                        </select>
                        @error('topic')
                            <p class="mt-1 text-[11px] text-rose-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Isi Pesan --}}
                    <div>
                        <label for="contact-message" class="block text-xs font-bold uppercase tracking-wider text-muted mb-1.5">
                            Pesan / Detail Pertanyaan <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="message"
                                  id="contact-message"
                                  rows="4"
                                  placeholder="Tuliskan kendala, kode booking, atau pertanyaan Anda selengkapnya..."
                                  class="input text-xs sm:text-sm @error('message') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                  required>{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-[11px] text-rose-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button type="submit" class="btn btn-primary w-full py-3 text-xs sm:text-sm font-bold flex items-center justify-center gap-2 rounded-xl shadow-xs">
                            <x-icon name="mail" class="h-4 w-4" />
                            <span>Kirim Pesan Sekarang</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Kolom Kanan: Saluran Bantuan Langsung & Info Operasional --}}
            <div class="lg:col-span-5 space-y-4">
                {{-- Card WhatsApp Tercepat --}}
                <div class="card p-6 border-brand/30 bg-surface space-y-4 relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-[11px] font-bold text-emerald-600 dark:text-emerald-400">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Online</span>
                        </span>
                        <span class="text-[11px] text-muted font-medium">Respon Tercepat</span>
                    </div>

                    <div class="space-y-1">
                        <h3 class="font-display text-base font-bold text-ink">WhatsApp Customer Care</h3>
                        <p class="text-xs text-muted leading-relaxed">
                            Butuh bantuan mendesak di venue atau konfirmasi instan? Hubungi tim support kami via WhatsApp resmi.
                        </p>
                    </div>

                    <div class="pt-1">
                        <a href="https://wa.me/"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn w-full bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl py-2.5 text-xs font-bold flex items-center justify-center gap-2 shadow-xs transition-colors">
                            <x-icon name="phone" class="h-4 w-4" />
                            <span>Chat WhatsApp Langsung</span>
                            <x-icon name="external" class="h-3.5 w-3.5 opacity-80" />
                        </a>
                    </div>
                </div>

                {{-- Card Informasi Kontak Lainnya --}}
                <div class="card p-6 space-y-4">
                    <h3 class="font-bold text-sm text-ink pb-2 border-b border-line">Informasi Operasional</h3>

                    <ul class="space-y-3.5 text-xs">
                        <li class="flex items-start gap-3 text-ink">
                            <div class="h-8 w-8 rounded-lg bg-surface border border-line flex items-center justify-center shrink-0 text-brand">
                                <x-icon name="mail" class="h-4 w-4" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-muted">Email Dukungan</span>
                                <a href="mailto:support@venyou.id" class="font-semibold hover:text-brand transition-colors">
                                    support@venyou.id
                                </a>
                            </div>
                        </li>

                        <li class="flex items-start gap-3 text-ink">
                            <div class="h-8 w-8 rounded-lg bg-surface border border-line flex items-center justify-center shrink-0 text-brand">
                                <x-icon name="clock" class="h-4 w-4" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-muted">Jam Layanan</span>
                                <span class="font-semibold">Setiap Hari: 07:00 – 23:00 WIB</span>
                            </div>
                        </li>

                        <li class="flex items-start gap-3 text-ink">
                            <div class="h-8 w-8 rounded-lg bg-surface border border-line flex items-center justify-center shrink-0 text-brand">
                                <x-icon name="pin" class="h-4 w-4" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-muted">Wilayah Operasional</span>
                                <span class="font-semibold">Surabaya, Sidoarjo, dan Malang Raya</span>
                            </div>
                        </li>
                    </ul>
                </div>

                {{-- Card FAQ Quick Link --}}
                <div class="rounded-2xl border border-line bg-surface/50 p-5 flex items-start gap-3">
                    <div class="h-8 w-8 rounded-lg bg-brand-soft text-brand flex items-center justify-center shrink-0">
                        <x-icon name="info" class="h-4 w-4" />
                    </div>
                    <div class="space-y-1 text-xs">
                        <p class="font-bold text-ink">Pertanyaan Umum?</p>
                        <p class="text-muted leading-relaxed">
                            Cek ringkasan jawaban terkait akurasi jadwal, sistem QRIS, dan kebijakan hujan di
                            <a href="{{ url('/#faq') }}" class="text-brand font-semibold hover:underline">FAQ Beranda &rarr;</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
