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

        if ($isDemo) {
            $messages = collect($this->demoMessages());
            $totalCount = $messages->count();
            $unreadCount = $messages->where('is_read', false)->count();
            $bookingCount = $messages->where('topic', 'booking')->count();
            $partnershipCount = $messages->where('topic', 'partnership')->count();
        } else {
            $query = ContactMessage::query()->latest();

            if ($request->filled('status')) {
                if ($request->status === 'unread') {
                    $query->where('is_read', false);
                } elseif ($request->status === 'read') {
                    $query->where('is_read', true);
                }
            }

            if ($request->filled('topic')) {
                $query->where('topic', $request->topic);
            }

            $messages = $query->paginate(15)->withQueryString();
            $totalCount = ContactMessage::count();
            $unreadCount = ContactMessage::where('is_read', false)->count();
            $bookingCount = ContactMessage::where('topic', 'booking')->count();
            $partnershipCount = ContactMessage::where('topic', 'partnership')->count();
        }

        return view('admin.messages.index', [
            'messages' => $messages,
            'isDemo' => $isDemo,
            'totalCount' => $totalCount,
            'unreadCount' => $unreadCount,
            'bookingCount' => $bookingCount,
            'partnershipCount' => $partnershipCount,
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
            icon: 'x'
        );

        return back()->with('success', "Pesan dari {$name} telah berhasil dihapus.");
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
                'email' => 'dimas.pratama@gmail.com',
                'phone' => '081234567890',
                'topic' => 'booking',
                'message' => 'Halo admin, apakah bisa booking lapangan futsal untuk turnamen kantor seharian penuh di hari Sabtu depan? Mohon infonya.',
                'is_read' => false,
                'created_at' => now()->subHours(2),
            ],
            [
                'id' => 2,
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahma@yahoo.com',
                'phone' => '085712345678',
                'topic' => 'payment',
                'message' => 'Saya sudah transfer via QRIS untuk booking Court A Badminton jam 19.00 malam ini, tapi statusnya masih menunggu verifikasi. Tolong dicek ya.',
                'is_read' => false,
                'created_at' => now()->subHours(5),
            ],
            [
                'id' => 3,
                'name' => 'Budi Santoso (Owner Arena Futsal)',
                'email' => 'budi.arenafutsal@gmail.com',
                'phone' => '082198765432',
                'topic' => 'partnership',
                'message' => 'Selamat siang tim VenYou, saya pemilik 4 lapangan futsal interlock di Rungkut Surabaya, ingin bergabung menjadi mitra venue. Mohon info teknis kerja samanya.',
                'is_read' => true,
                'created_at' => now()->subDays(1),
            ],
            [
                'id' => 4,
                'name' => 'Andi Wijaya',
                'email' => 'andi.wijaya@outlook.com',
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
