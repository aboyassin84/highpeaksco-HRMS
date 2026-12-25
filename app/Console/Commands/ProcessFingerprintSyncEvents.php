<?php

namespace App\Console\Commands;

use App\Http\Controllers\AttendanceController;
use App\Models\FingerprintSyncEvent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProcessFingerprintSyncEvents extends Command
{
    protected $signature = 'fingerprint:process-sync {--limit=100}';
    protected $description = 'معالجة أحداث البصمة من الجدول الوسيط fingerprint_sync_events';

    public function handle()
    {
        $limit = (int) $this->option('limit');
        $pending = FingerprintSyncEvent::where('processed', false)->count();
        $oldest = FingerprintSyncEvent::where('processed', false)
            ->orderBy('id')
            ->value('id');

        Log::channel('fingerprint_cron')->info('process-sync start', [
            'pending' => $pending,
            'oldest_unprocessed_id' => $oldest,
            'limit' => $limit,
            'php' => PHP_BINARY,
            'time' => now()->toDateTimeString(),
        ]);

        try {
            $controller = app(AttendanceController::class);
            $result = $controller->processPendingSyncEvents($limit);
        } catch (Throwable $e) {
            Log::channel('fingerprint_cron')->error('process-sync crashed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            $this->error($e->getMessage());

            return 1;
        }

        Log::channel('fingerprint_cron')->info('process-sync done', $result);

        if ($result['total'] === 0) {
            $this->info('لا توجد أحداث معلقة للمعالجة.');
            return 0;
        }

        $this->info("تمت المعالجة: {$result['processed']} | فشل: {$result['failed']} | إجمالي: {$result['total']}");

        return 0;
    }
}
