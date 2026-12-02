<?php

namespace App\Console\Commands;

use App\Services\Chatbot\ChatbotService;
use Illuminate\Console\Command;

class PruneChatbotMessagesCommand extends Command
{
    protected $signature = 'chatbot:prune-messages {--days= : Lama penyimpanan hari sebelum dibersihkan (default dari config)}';

    protected $description = 'Hapus riwayat percakapan chatbot yang melewati batas penyimpanan audit (default 30 hari)';

    public function handle(ChatbotService $chatbot): int
    {
        $daysOption = $this->option('days');
        $days = $daysOption !== null ? max(1, (int) $daysOption) : null;

        $deleted = $chatbot->pruneExpired($days);

        $this->info("Berhasil membersihkan {$deleted} riwayat pesan chatbot kedaluwarsa.");

        return self::SUCCESS;
    }
}
