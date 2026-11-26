<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\Export\SimpleXlsxExporter;
use App\Support\Demo\DemoData;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ActivityLogController extends Controller
{
    public function index(): View
    {
        $paginator = null;
        $rows = [];

        if (ActivityLog::exists()) {
            $paginator = ActivityLog::latest()->paginate(20)->withQueryString();
            $rows = collect($paginator->items())->map(fn (ActivityLog $a) => [
                'time' => Carbon::parse($a->created_at)->diffForHumans(),
                'actor' => $a->actor_name,
                'action' => $a->action,
                'target' => $a->target,
                'tone' => $a->tone,
                'icon' => $a->icon,
            ])->all();
        } else {
            $rows = DemoData::preview(fn () => DemoData::activities(12));
        }

        return view('admin.activity-logs.index', [
            'rows' => $rows,
            'paginator' => $paginator,
        ]);
    }

    /**
     * Unduh log aktivitas dalam format XLSX.
     */
    public function export(Request $request): BinaryFileResponse
    {
        $rows = [];
        $no = 1;

        if (ActivityLog::exists()) {
            $logs = ActivityLog::latest()->get();
            foreach ($logs as $a) {
                $rows[] = [
                    $no++,
                    $a->created_at ? $a->created_at->format('Y-m-d H:i:s') : '-',
                    $a->actor_name ?: 'Sistem',
                    $a->action ?: '-',
                    $a->target ?: '-',
                    strtoupper($a->tone ?: 'INFO'),
                ];
            }
        } else {
            $demoRows = DemoData::preview(fn () => DemoData::activities(20));
            foreach ($demoRows as $a) {
                $rows[] = [
                    $no++,
                    $a['time'] ?? now()->format('Y-m-d H:i:s'),
                    $a['actor'] ?? 'Admin',
                    $a['action'] ?? '-',
                    $a['target'] ?? '-',
                    strtoupper($a['tone'] ?? 'INFO'),
                ];
            }
        }

        $headers = [
            'No',
            'Waktu Kejadian',
            'Aktor / Pelaku',
            'Tindakan',
            'Target Entitas',
            'Kategori Tone',
        ];

        $columnWidths = [
            0 => 6,   // No
            1 => 22,  // Waktu
            2 => 24,  // Aktor
            3 => 32,  // Tindakan
            4 => 32,  // Target
            5 => 16,  // Tone
        ];

        return SimpleXlsxExporter::download(
            filename: 'audit-log-aktivitas-venyou-'.now()->format('Ymd-His').'.xlsx',
            sheetTitle: 'Activity Log',
            headers: $headers,
            rows: $rows,
            columnWidths: $columnWidths,
            title: 'VENYOU · AUDIT TRAIL & LOG AKTIVITAS SISTEM',
            subtitle: 'Dicetak pada '.now()->translatedFormat('d F Y H:i').' WIB'
        );
    }
}
