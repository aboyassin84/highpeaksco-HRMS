<?php

namespace App\Support;

use App\Models\Permission;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ViewOnly
{
    public const PERMISSION = 'فيو';

    /** طلبات عرض تُرسل POST من غير ما تحفظ بيانات. */
    public const READ_ROUTES = [
        'logout',
        'impersonation.stop',
        'report.project_costs',
        'payroll.process-selected-projects',
        'payroll.v2.process-selected-projects',
    ];

    public static function ensurePermission(): void
    {
        try {
            if (!Schema::hasTable('permissions')) {
                return;
            }

            Cache::remember('hrms.permission.view_only', 86400, function () {
                $attributes = [];
                if (Schema::hasColumn('permissions', 'group_name')) {
                    $attributes['group_name'] = 'النظام';
                }

                Permission::firstOrCreate(['name' => self::PERMISSION], $attributes);

                return true;
            });
        } catch (\Throwable $e) {
            // Boot-time lookup must not crash artisan when the database is unavailable.
        }
    }

    public static function active(): bool
    {
        if (app()->runningInConsole() || !auth()->check()) {
            return false;
        }

        $request = request();
        if ($request->attributes->has('hrms_view_only')) {
            return (bool) $request->attributes->get('hrms_view_only');
        }

        $user = auth()->user();
        $locked = ($user->role ?? null) !== 'admin'
            && $user->hasPermission(self::PERMISSION);

        $request->attributes->set('hrms_view_only', $locked);

        return $locked;
    }
}
