<?php

namespace App\Console\Commands;

use App\Support\HrmsPermission;
use Illuminate\Console\Command;

class SyncPermissionMatrix extends Command
{
    protected $signature = 'hrms:sync-permission-matrix {--dry-run : إنشاء الصلاحيات الجديدة فقط بدون حذف}';

    protected $description = 'حذف الصلاحيات القديمة وبناء صلاحيات كل بند في القائمة من الصفر';

    public function handle(): int
    {
        if ($this->option('dry-run')) {
            HrmsPermission::ensureActionPermissions();
            $this->comment('تم إنشاء الصلاحيات الجديدة فقط. بدون --dry-run تُحذف القديمة.');

            return self::SUCCESS;
        }

        $this->warn('سيتم حذف كل صلاحية ليست في جدول البنود الجديد.');
        $result = HrmsPermission::rebuildFromScratch();
        $this->info('صلاحيات النظام الجديد: '.$result['kept']);
        $this->info('مستخدمون: '.$result['users']);
        $this->comment('حسابات الأدمن حصلت على كل الصلاحيات. باقي المستخدمين احتفظوا بعرض الصفحات التي كانت لديهم.');

        return self::SUCCESS;
    }
}
