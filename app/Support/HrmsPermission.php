<?php

namespace App\Support;

use App\Models\Permission;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class HrmsPermission
{
    public const ACTIONS = [
        'view' => 'عرض',
        'create' => 'إضافة',
        'edit' => 'تعديل',
        'delete' => 'حذف',
        'print' => 'طباعة',
        'export' => 'تصدير',
        'approve' => 'اعتماد',
    ];

    public static function catalog(): array
    {
        return config('hrms_screens.groups', []);
    }

    public static function actionPermissionName(string $screen, string $action): string
    {
        if ($action === 'view') {
            return $screen;
        }

        $label = self::ACTIONS[$action] ?? $action;

        return $screen.'|'.$label;
    }

    public static function currentScreen(): ?string
    {
        $route = Route::currentRouteName();
        if (!$route) {
            return null;
        }

        foreach (self::catalog() as $group) {
            foreach ($group['pages'] ?? [] as $page) {
                foreach ($page['routes'] ?? [] as $pattern) {
                    if ($route === $pattern || Str::is($pattern, $route)) {
                        return $page['name'];
                    }
                }
            }
        }

        return null;
    }

    public static function ensureActionPermissions(): void
    {
        $hasGroup = \Illuminate\Support\Facades\Schema::hasColumn('permissions', 'group_name');
        foreach (self::catalog() as $group) {
            foreach ($group['pages'] ?? [] as $page) {
                foreach ($page['actions'] as $action) {
                    $payload = ['name' => self::actionPermissionName($page['name'], $action)];
                    if ($hasGroup) {
                        Permission::firstOrCreate($payload, ['group_name' => $group['name']]);
                    } else {
                        Permission::firstOrCreate($payload);
                    }
                }
            }
        }
    }

    public static function usedNames(): array
    {
        $names = [];
        foreach (self::catalog() as $group) {
            if (!empty($group['module'])) {
                $names[] = $group['module'];
            }
            foreach ($group['pages'] ?? [] as $page) {
                foreach ($page['actions'] as $action) {
                    $names[] = self::actionPermissionName($page['name'], $action);
                }
            }
        }

        return array_values(array_unique($names));
    }

    /**
     * Expand old global add/edit/delete/print into per-page matrix permissions
     * without removing anything. Safe to run more than once.
     */
    public static function syncLegacyAssignments(bool $dryRun = false): array
    {
        self::ensureActionPermissions();

        if (\Illuminate\Support\Facades\Schema::hasColumn('permissions', 'group_name')) {
            Permission::query()
                ->where(function ($q) {
                    $q->where('name', 'شفرات الموبايل')
                        ->orWhere('name', 'like', 'شفرات الموبايل|%');
                })
                ->update(['group_name' => 'إدارة الأصول']);
        }

        $byName = Permission::all()->keyBy('name');
        $globals = [
            'إضافة' => 'create',
            'تعديل' => 'edit',
            'حذف' => 'delete',
            'طباعة' => 'print',
        ];
        $viewImplies = [
            'طباعة المرتبات' => ['print'],
            'اعتماد دفعة' => ['approve'],
            'اعتمادات الدفعات' => ['approve'],
        ];
        $legacy = [
            'تعيين و تسليم شفرات' => [['شفرات الموبايل', 'create'], ['شفرات الموبايل', 'edit']],
            'إضافة و تعديل المولد' => [['المولدات و الخلاطات', 'create'], ['المولدات و الخلاطات', 'edit']],
            'إضافة و تعديل العقود' => [['عقود العمل', 'create'], ['عقود العمل', 'edit']],
            'إضافة و تعديل الاجازات' => [['طلبات الأجازات', 'create'], ['طلبات الأجازات', 'edit']],
            'تعديل حضور و انصراف' => [['الحضور و الانصراف', 'edit']],
            'حفظ الحضور الجماعي' => [['الحضور و الانصراف', 'create']],
            'حذف حضور و انصراف' => [['الحضور و الانصراف', 'delete']],
            'اعتماد الاضافي' => [['تسجيل الإضافي اليومي', 'approve']],
            'اعتماد الإضافي اليومي' => [['تسجيل الإضافي اليومي', 'approve']],
            'تعديل اعتماد الإضافي اليومي' => [['تسجيل الإضافي اليومي', 'edit']],
            'طباعة الاعتماد الجزئي' => [['اعتمادات الدفعات', 'print']],
            'تعديل الشهور المقفلة' => [['إدارة الشهور المقفلة', 'edit']],
        ];

        $assetEditScreens = [];
        foreach (self::catalog() as $group) {
            if (($group['name'] ?? '') !== 'إدارة الأصول') {
                continue;
            }
            foreach ($group['pages'] ?? [] as $page) {
                if (in_array('edit', $page['actions'], true)) {
                    $assetEditScreens[] = $page['name'];
                }
            }
        }

        $attached = 0;
        $usersTouched = 0;
        $users = \App\Models\User::with('permissions')->get();

        foreach ($users as $user) {
            $owned = $user->permissions->pluck('name')->all();
            $wanted = [];

            foreach (self::catalog() as $group) {
                foreach ($group['pages'] ?? [] as $page) {
                    $screen = $page['name'];
                    if (!in_array($screen, $owned, true)) {
                        continue;
                    }
                    foreach ($page['actions'] as $action) {
                        if ($action === 'view') {
                            continue;
                        }
                        foreach ($globals as $globalName => $globalAction) {
                            if ($globalAction === $action && in_array($globalName, $owned, true)) {
                                $wanted[] = self::actionPermissionName($screen, $action);
                            }
                        }
                        if ($action === 'export' && in_array('طباعة', $owned, true)) {
                            $wanted[] = self::actionPermissionName($screen, $action);
                        }
                    }
                    foreach ($viewImplies[$screen] ?? [] as $implied) {
                        $wanted[] = self::actionPermissionName($screen, $implied);
                    }
                }
            }

            if (in_array('تعديل الأصول', $owned, true)) {
                foreach ($assetEditScreens as $screen) {
                    if (in_array($screen, $owned, true)) {
                        $wanted[] = self::actionPermissionName($screen, 'edit');
                    }
                }
            }

            foreach ($legacy as $oldName => $pairs) {
                if (!in_array($oldName, $owned, true)) {
                    continue;
                }
                foreach ($pairs as [$screen, $action]) {
                    $wanted[] = self::actionPermissionName($screen, $action);
                }
            }

            $ids = [];
            foreach (array_unique($wanted) as $name) {
                $perm = $byName->get($name);
                if (!$perm || $user->permissions->contains('id', $perm->id)) {
                    continue;
                }
                $ids[] = $perm->id;
            }

            if (!$ids) {
                continue;
            }
            $usersTouched++;
            $attached += count($ids);
            if (!$dryRun) {
                $user->permissions()->attach($ids);
            }
        }

        return [
            'attached' => $attached,
            'users' => $usersTouched,
            'dry_run' => $dryRun,
        ];
    }
}
