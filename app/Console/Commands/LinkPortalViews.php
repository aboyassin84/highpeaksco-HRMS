<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class LinkPortalViews extends Command
{
    protected $signature = 'hrms:link-portal-views';

    protected $description = 'إنشاء VIEW في قاعدة HRMS للجداول الموجودة في قاعدة الموبايل';

    protected array $tables = [
        'custody_maintenance_requests',
        'portal_company_bylaws',
        'portal_notifications',
        'portal_notification_recipients',
        'portal_push_subscriptions',
    ];

    public function handle(): int
    {
        $mobileDb = (string) config('database.connections.portal.database');

        if ($mobileDb === '') {
            $this->error('PORTAL_DB_DATABASE غير مضبوط في .env');

            return self::FAILURE;
        }

        $this->info("قاعدة الموبايل: {$mobileDb}");

        try {
            DB::connection('portal')->select('select 1');
        } catch (Throwable $e) {
            $this->error('فشل الاتصال بقاعدة الموبايل. راجع PORTAL_DB_USERNAME و PORTAL_DB_PASSWORD.');
            $this->line($e->getMessage());

            return self::FAILURE;
        }

        foreach ($this->tables as $table) {
            try {
                DB::connection('portal')->table($table)->limit(1)->get();
            } catch (Throwable $e) {
                $this->warn("تخطي {$table}: غير موجود في قاعدة الموبايل.");
                continue;
            }

            $quotedDb = str_replace('`', '``', $mobileDb);
            $quotedTable = str_replace('`', '``', $table);

            DB::statement("DROP VIEW IF EXISTS `{$quotedTable}`");
            DB::statement("DROP TABLE IF EXISTS `{$quotedTable}`");
            DB::statement(
                "CREATE SQL SECURITY INVOKER VIEW `{$quotedTable}` AS SELECT * FROM `{$quotedDb}`.`{$quotedTable}`"
            );

            $count = DB::table($table)->count();
            $this->info("VIEW {$table} ← {$mobileDb}.{$table}  ({$count} صف)");
        }

        $this->info('تم.');

        return self::SUCCESS;
    }
}
