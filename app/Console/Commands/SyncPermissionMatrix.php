<?php

namespace App\Console\Commands;

use App\Support\HrmsPermission;
use Illuminate\Console\Command;

class SyncPermissionMatrix extends Command
{
    protected $signature = 'hrms:sync-permission-matrix {--dry-run : عرض العدد بدون حفظ}';

    protected $description = 'ترحيل صلاحيات الإضافة/التعديل/الحذف العامة إلى صلاحيات كل صفحة في الجدول الجديد';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $this->info($dry ? 'تجربة بدون حفظ...' : 'جاري ترحيل الصلاحيات...');

        $result = HrmsPermission::syncLegacyAssignments($dry);

        $this->info('مستخدمون تم تحديثهم: '.$result['users']);
        $this->info('صلاحيات صفحة أُضيفت: '.$result['attached']);

        if ($dry) {
            $this->comment('لم يُحفظ شيء. شغّل الأمر بدون --dry-run للتنفيذ.');
        } else {
            $this->comment('الصلاحيات القديمة لم تُحذف. الجدول الجديد يعكس ما كان عند كل مستخدم.');
        }

        return self::SUCCESS;
    }
}
