<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $cronLog = storage_path('logs/fingerprint-cron.log');

        $schedule->call(function () {
            \Illuminate\Support\Facades\Log::channel('fingerprint_cron')->info('scheduler heartbeat', [
                'time' => now()->toDateTimeString(),
                'pending_sync' => \App\Models\FingerprintSyncEvent::where('processed', false)->count(),
            ]);
        })->everyMinute()->name('fingerprint-cron-heartbeat');

        $schedule->command('fingerprint:process')->everyMinute();

        $schedule->command('fingerprint:process-sync --limit=100')
            ->everyMinute()
            ->withoutOverlapping(10)
            ->appendOutputTo($cronLog);
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}