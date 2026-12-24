<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\AttendanceController;
use App\Models\FingerprintSyncEvent;

class ProcessFingerprintSyncEvents extends Command
{
    protected $signature = 'fingerprint:process-sync {--limit=100}';
    protected $description = 'معالجة أحداث البصمة من الجدول الوسيط fingerprint_sync_events';

    public function handle()
    {
        $limit = (int) $this->option('limit');

        $controller = app(AttendanceController::class);
        $result = $controller->processPendingSyncEvents($limit);

        if ($result['total'] === 0) {
            $this->info('لا توجد أحداث معلقة للمعالجة.');
            return 0;
        }

        $this->info("تمت المعالجة: {$result['processed']} | فشل: {$result['failed']} | إجمالي: {$result['total']}");

        return 0;
    }
}