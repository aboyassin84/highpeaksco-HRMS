<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class LinkPortalViews extends Command
{
    protected $signature = 'hrms:link-portal-views';

    protected $description = 'التحقق من قاعدة الموبايل وربط جداول البوابة بدون فيو عبر اتصال portal';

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

        $missing = [];
        $empty = [];

        foreach ($this->tables as $table) {
            try {
                $count = DB::connection('portal')->table($table)->count();
                $this->info("{$table}: {$count} صف");
                if ($count === 0) {
                    $empty[] = $table;
                }
            } catch (Throwable $e) {
                $this->warn("غير موجود في قاعدة الموبايل: {$table}");
                $missing[] = $table;
            }
        }

        if ($missing || $empty) {
            $this->newLine();
            $this->warn('قاعدة highpeak2_HRMS_Mobile على السيرفر الجديد مش نفس بيانات السيرفر القديم.');
            $this->line('استورد دامب tzqjcipe_HRMS_Mobile القديم داخل highpeak2_HRMS_Mobile.');
        }

        $this->newLine();
        $this->comment('الفيو عبر يوزر HRMS مش هينفع على الاستضافة: كل قاعدة ليوزر. التطبيق هيستخدم اتصال portal مباشرة.');

        return self::SUCCESS;
    }
}
