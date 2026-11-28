<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Tampilkan halaman kontak & pusat bantuan VenYou.
     */
    public function index(): View
    {
        return view('contact');
    }

    /**
     * Tangani pengiriman formulir pesan / pertanyaan pengguna.
     */
    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'topic' => ['required', 'string', 'in:booking,payment,partnership,general'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'topic.required' => 'Silakan pilih topik pertanyaan.',
            'message.required' => 'Pesan tidak boleh kosong.',
            'message.min' => 'Pesan minimal terdiri dari 10 karakter.',
        ]);

        // Simpan pesan ke database agar dapat dibaca di Panel Admin
        if (Schema::hasTable('contact_messages')) {
            ContactMessage::create($validated);
        }

        // Catatan: Pemicu notifikasi dan log aktivitas sistem untuk admin
        ActivityLog::log(
            action: 'mengirim pesan bantuan',
            target: "Topik: {$validated['topic']} dari {$validated['name']} ({$validated['email']})",
            tone: 'brand',
            icon: 'mail'
        );

        return back()->with('success', 'Terima kasih, '.$validated['name'].'! Pesan Anda telah kami terima. Tim Customer Care VenYou akan segera menghubungi Anda.');
    }
}
