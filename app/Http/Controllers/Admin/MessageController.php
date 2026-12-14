<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    /**
     * Tampilkan daftar pesan masuk dari formulir kontak.
     */
    public function index(Request $request): View
    {
        $isDemo = (bool) config('venyou.demo_data') && ContactMessage::count() === 0;
        $tab = $request->query('tab', 'all');

        if ($isDemo) {
            $allDemo = collect($this->demoMessages());
            $totalCount = $allDemo->count();
            $unreadCount = $allDemo->where('is_read', false)->count();
            $readCount = $allDemo->where('is_read', true)->count();

            if ($tab === 'unread') {
                $messages = $allDemo->where('is_read', false);
            } elseif ($tab === 'read') {
                $messages = $allDemo->where('is_read', true);
            } else {
                $messages = $allDemo;
            }
        } else {
            $query = ContactMessage::query()->latest();

            if ($tab === 'unread' || $request->status === 'unread') {
                $query->where('is_read', false);
            } elseif ($tab === 'read' || $request->status === 'read') {
                $query->where('is_read', true);
            }

            if ($request->filled('topic')) {
                $query->where('topic', $request->topic);
            }

            $messages = $query->paginate(15)->withQueryString();

            $counts = ContactMessage::query()
                ->selectRaw('count(*) as total, sum(case when is_read = 0 then 1 else 0 end) as unread, sum(case when is_read = 1 then 1 else 0 end) as read_count')
                ->first();

            $totalCount = (int) ($counts->total ?? 0);
            $unreadCount = (int) ($counts->unread ?? 0);
            $readCount = (int) ($counts->read_count ?? 0);
        }

        return view('admin.messages.index', [
            'messages' => $messages,
            'isDemo' => $isDemo,
            'currentTab' => $tab,
            'totalCount' => $totalCount,
            'unreadCount' => $unreadCount,
            'readCount' => $readCount,
        ]);
    }

    /**
     * Ambil data detail pesan untuk modal dan otomatis tandai telah dibaca.
     */
    public function show(ContactMessage $message): JsonResponse
    {
        if (! $message->is_read) {
            $message->markAsRead();
        }

        return response()->json([
            'id' => $message->id,
            'name' => $message->name,
            'email' => $message->email,
            'phone' => $message->phone ?? '-',
            'topic' => $message->topic,
            'topic_label' => $message->topic_label,
            'message' => $message->message,
            'is_read' => $message->is_read,
            'created_at' => $message->created_at->format('d M Y, H:i'),
            'whatsapp_url' => $message->whatsapp_url,
            'mailto_url' => 'mailto:'.$message->email.'?subject='.rawurlencode('Tanggapan VenYou: '.$message->topic_label),
        ]);
    }

    /**
     * Ubah status baca/belum baca pesan.
     */
    public function toggleRead(ContactMessage $message): RedirectResponse
    {
        if ($message->is_read) {
            $message->markAsUnread();
            $status = 'belum dibaca';
        } else {
            $message->markAsRead();
            $status = 'sudah dibaca';
        }

        return back()->with('success', "Pesan dari {$message->name} berhasil ditandai sebagai {$status}.");
    }

    /**
     * Hapus pesan kontak.
     */
    public function destroy(ContactMessage $message): RedirectResponse
    {
        $name = $message->name;
        $message->delete();

        ActivityLog::log(
            action: 'menghapus pesan kontak',
            target: "Pesan dari {$name}",
            tone: 'danger',
            icon: 'trash'
        );

        return back()->with('success', "Pesan dari {$name} telah berhasil dihapus.");
    }

    /**
     * Aksi massal untuk pesan kontak (tandai dibaca, tandai belum dibaca, hapus).
     */
    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
            'action' => ['required', 'string', 'in:mark_read,mark_unread,delete'],
        ]);

        $needed = $validated['action'] === 'delete' ? 'message-delete' : 'message-list';
        abort_unless($request->user()->hasPermission($needed), 403, "Anda tidak memiliki izin [{$needed}].");

        $messages = ContactMessage::whereIn('id', $validated['ids'])->get();
        $count = $messages->count();

        if ($count === 0) {
            return back()->with('error', 'Tidak ada pesan valid yang dapat diproses.');
        }

        switch ($validated['action']) {
            case 'mark_read':
                ContactMessage::whereIn('id', $validated['ids'])->update(['is_read' => true]);

                ActivityLog::log(
                    action: 'menandai dibaca pesan massal',
                    target: "{$count} pesan kontak",
                    tone: 'info',
                    icon: 'check'
                );

                return back()->with('success', "{$count} pesan berhasil ditandai sebagai sudah dibaca.");

            case 'mark_unread':
                ContactMessage::whereIn('id', $validated['ids'])->update(['is_read' => false]);

                ActivityLog::log(
                    action: 'menandai belum dibaca pesan massal',
                    target: "{$count} pesan kontak",
                    tone: 'info',
                    icon: 'eye-off'
                );

                return back()->with('success', "{$count} pesan berhasil ditandai sebagai belum dibaca.");

            case 'delete':
                ContactMessage::whereIn('id', $validated['ids'])->delete();

                ActivityLog::log(
                    action: 'menghapus pesan massal',
                    target: "{$count} pesan kontak",
                    tone: 'danger',
                    icon: 'trash'
                );

                return back()->with('success', "{$count} pesan berhasil dihapus.");
        }

        return back();
    }

    /**
     * Data contoh untuk pratinjau jika demo_data aktif dan database masih kosong.
     *
     * @return array<int, ContactMessage>
     */
    private function demoMessages(): array
    {
        $samples = [
            [
                'id' => 1,
                'name' => 'Dimas Pratama',
                'email' => 'dimas.pratama@example.test',
                'phone' => '081234567890',
                'topic' => 'booking',
                'message' => 'Halo admin, apakah bisa booking lapangan futsal untuk turnamen kantor seharian penuh di hari Sabtu depan? Mohon infonya.',
                'is_read' => false,
                'created_at' => now()->subHours(2),
            ],
            [
                'id' => 2,
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahma@example.test',
                'phone' => '085712345678',
                'topic' => 'payment',
                'message' => 'Saya sudah transfer via QRIS untuk booking Court A Badminton jam 19.00 malam ini, tapi statusnya masih menunggu verifikasi. Tolong dicek ya.',
                'is_read' => false,
                'created_at' => now()->subHours(5),
            ],
            [
                'id' => 3,
                'name' => 'Budi Santoso (Owner Arena Futsal)',
                'email' => 'budi.arenafutsal@example.test',
                'phone' => '082198765432',
                'topic' => 'partnership',
                'message' => 'Selamat siang tim VenYou, saya pemilik 4 lapangan futsal interlock di Rungkut Surabaya, ingin bergabung menjadi mitra venue. Mohon info teknis kerja samanya.',
                'is_read' => true,
                'created_at' => now()->subDays(1),
            ],
            [
                'id' => 4,
                'name' => 'Andi Wijaya',
                'email' => 'andi.wijaya@example.test',
                'phone' => '081345678901',
                'topic' => 'general',
                'message' => 'Apakah di GOR Badminton Jaya Utama tersedia penyewaan raket dan shuttlecock di lokasi? Terima kasih.',
                'is_read' => true,
                'created_at' => now()->subDays(2),
            ],
        ];

        return array_map(function ($row) {
            $msg = new ContactMessage($row);
            $msg->id = $row['id'];
            $msg->created_at = $row['created_at'];

            return $msg;
        }, $samples);
    }
}
