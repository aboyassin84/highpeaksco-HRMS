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

    /**
     * Old unique permission names → current matrix names.
     * A check succeeds if the user has any mapped name.
     */
    public const ALIASES = [
        'حذف حضور و انصراف' => ['الحضور و الانصراف|حذف'],
        'تعديل حضور و انصراف' => ['الحضور و الانصراف|تعديل'],
        'إضافة حضور و انصراف' => ['الحضور و الانصراف|إضافة'],
        'تسجيل حضور VIP' => ['الحضور و الانصراف|إضافة'],
        'حفظ الحضور الجماعي' => [
            'تسجيل الحضور الجماعي|إضافة',
            'الحضور فقط|إضافة',
            'الانصراف فقط|إضافة',
        ],
        'إدارة الملاحظات' => ['ملاحظات'],
        'إستلام المذكرات' => ['إدارة المذكرات', 'إدارة المذكرات|تعديل'],
        'حذف المذكرات' => ['إدارة المذكرات|حذف'],
        'مراجعة التنبيهات' => ['تنبيهات الحركة اليومية'],
        'المستندات' => ['الموظفون|تعديل'],
        'تعديل مستندات' => ['الموظفون|تعديل'],
        'حذف المستندات' => ['الموظفون|حذف', 'الموظفون|تعديل'],
        'تعيين موظف' => ['طلبات التوظيف|اعتماد', 'طلبات التوظيف|تعديل'],
        'إضافة و تعديل العقود' => ['عقود العمل|إضافة', 'عقود العمل|تعديل'],
        'إضافة و تعديل الاجازات' => ['طلبات الأجازات|إضافة', 'طلبات الأجازات|تعديل', 'تقرير الاجازات السنوية'],
        'إذون الانصراف و الغياب' => ['إذن انصراف', 'إذن غياب'],
        'تنبيه العقود و الاجازات' => ['التنبيهات', 'عقود العمل'],
        'تنبيهات التعيينات' => ['طلبات التوظيف', 'التنبيهات'],
        'صرف مرتبات يدوي' => ['سجل صرف المرتبات', 'سجل صرف المرتبات|تعديل'],
        'طباعة الاعتماد الجزئي' => ['اعتمادات الدفعات|طباعة', 'اعتماد دفعة|طباعة'],
        'حذف الخصومات' => ['الخصومات والمكافآت|حذف'],
        'اعتماد الاضافي' => ['مراجعة الإضافي اليومي|اعتماد', 'تسجيل الإضافي اليومي|اعتماد'],
        'اعتماد الإضافي اليومي' => ['مراجعة الإضافي اليومي|اعتماد', 'تسجيل الإضافي اليومي|اعتماد'],
        'تعديل اعتماد الإضافي اليومي' => ['مراجعة الإضافي اليومي|تعديل'],
        'تطبيق الإضافي اليومي' => ['مراجعة الإضافي اليومي|تعديل', 'تسجيل الإضافي اليومي|تعديل'],
        'تعديل الشهور المقفلة' => ['إدارة الشهور المقفلة|تعديل'],
        'تعيين و تسليم شفرات' => ['شفرات الموبايل|تعديل', 'شفرات الموبايل'],
        'تعديل مولد' => ['المولدات و الخلاطات|تعديل'],
        'حذف مولد' => ['المولدات و الخلاطات|حذف'],
        'إضافة و تعديل المولد' => ['المولدات و الخلاطات|إضافة', 'المولدات و الخلاطات|تعديل'],
        'إضافة مستخدم' => ['إضافة مستخدم|إضافة'],
    ];

    public static function gateAllows(\App\Models\User $user, string $ability): ?bool
    {
        if ($user->role === 'admin') {
            return true;
        }
        if (self::userHas($user, $ability)) {
            return true;
        }

        return null;
    }

    public static function userHas(\App\Models\User $user, string $ability): bool
    {
        if ($user->hasPermission($ability)) {
            return true;
        }

        $legacyActions = array_values(self::ACTIONS);
        if (in_array($ability, $legacyActions, true)) {
            $screen = self::currentScreen();
            if ($screen && $user->hasPermission($screen.'|'.$ability)) {
                return true;
            }
            if ($ability === 'عرض' && $screen && $user->hasPermission($screen)) {
                return true;
            }
        }

        foreach (self::ALIASES[$ability] ?? [] as $mapped) {
            if ($user->hasPermission($mapped)) {
                return true;
            }
        }

        return false;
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
            if (!empty($group['module'])) {
                $module = ['name' => $group['module']];
                if ($hasGroup) {
                    Permission::firstOrCreate($module, ['group_name' => $group['name']]);
                } else {
                    Permission::firstOrCreate($module);
                }
            }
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

        self::absorbLegacyScreenPermissions();
        self::retireRemovedPermissions();
    }

    public const RETIRED_NAMES = [
        'منظومات خارجية',
    ];

    public static function retireRemovedPermissions(): void
    {
        foreach (self::RETIRED_NAMES as $name) {
            $perm = Permission::where('name', $name)->first();
            if (!$perm) {
                continue;
            }
            $perm->users()->detach();
            $perm->delete();
        }
    }

    /**
     * Remove leftover page-name rows (e.g. إضافة مستخدم) after the matrix
     * moved them to an action name like إضافة مستخدم|إضافة.
     */
    public static function absorbLegacyScreenPermissions(): void
    {
        foreach (self::catalog() as $group) {
            foreach ($group['pages'] ?? [] as $page) {
                $actions = $page['actions'] ?? [];
                if (in_array('view', $actions, true)) {
                    continue;
                }

                $legacy = Permission::where('name', $page['name'])->first();
                if (!$legacy) {
                    continue;
                }

                $officialNames = [];
                foreach ($actions as $action) {
                    $officialNames[] = self::actionPermissionName($page['name'], $action);
                }
                $officialIds = Permission::whereIn('name', $officialNames)->pluck('id')->all();
                if ($officialIds) {
                    foreach ($legacy->users()->allRelatedIds() as $userId) {
                        $user = \App\Models\User::find($userId);
                        if ($user) {
                            $user->permissions()->syncWithoutDetaching($officialIds);
                        }
                    }
                }

                $legacy->users()->detach();
                $legacy->delete();
            }
        }
    }

    public static function catalogScreenNames(): array
    {
        $names = [];
        foreach (self::catalog() as $group) {
            foreach ($group['pages'] ?? [] as $page) {
                $names[] = $page['name'];
            }
        }

        return array_values(array_unique($names));
    }

    public static function extraHiddenNames(): array
    {
        $names = array_merge(self::usedNames(), self::adminOnlyPermissionNames(), self::catalogScreenNames(), self::RETIRED_NAMES);
        foreach (self::catalogScreenNames() as $screen) {
            foreach (self::ACTIONS as $action => $label) {
                $names[] = self::actionPermissionName($screen, $action);
            }
        }

        return array_values(array_unique($names));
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

    public static function adminOnlyPermissionNames(): array
    {
        $names = [];
        foreach (self::catalog() as $group) {
            if (empty($group['admin_only'])) {
                continue;
            }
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

    public static function canAddUser(?\App\Models\User $user = null): bool
    {
        $user = $user ?: auth()->user();
        if (!$user) {
            return false;
        }

        return $user->can('إضافة مستخدم') || $user->can('إضافة مستخدم|إضافة');
    }

    public static function grantCatalogToAdmins(): void
    {
        $ids = Permission::whereIn('name', self::usedNames())->pluck('id')->all();
        if (!$ids) {
            return;
        }

        foreach (\App\Models\User::where('role', 'admin')->get() as $admin) {
            $admin->permissions()->syncWithoutDetaching($ids);
        }
    }

    /**
     * Wipe legacy permissions and keep only the per-page matrix.
     * Admins get every new permission. Other users keep matching screen/module view names only.
     */
    public static function rebuildFromScratch(): array
    {
        self::ensureActionPermissions();

        $keepNames = self::usedNames();
        if (!in_array('الصلاحيات', $keepNames, true)) {
            $keepNames[] = 'الصلاحيات';
        }

        $aliases = [
            'إدارة الملاحظات' => ['ملاحظات'],
            'سكن الشركة' => ['سكن الشركة', 'إدارة سكن الموظفين'],
            'عقود العمل' => ['عقود العمل', 'إدارة تحت التدريب'],
            'المسميات الوظيفية' => ['المسميات الوظيفية', 'تقرير الوظائف'],
            'منظومة' => ['منظومة', 'إظهار المرتبات في البوابة', 'طلبات بوابة الموظفين', 'إشعارات البوابة', 'لائحة الشركة في البوابة'],
            'إضافة مستخدم' => ['إضافة مستخدم|إضافة'],
        ];

        $keepIds = Permission::whereIn('name', $keepNames)->pluck('id');
        if ($keepIds->count() < 20) {
            throw new \RuntimeException('كتالوج الصلاحيات غير مكتمل. تم إيقاف الحذف.');
        }
        $users = \App\Models\User::with('permissions')->get();
        $restore = [];
        foreach ($users as $user) {
            $owned = $user->permissions->pluck('name')->all();
            $names = array_values(array_intersect($owned, $keepNames));
            foreach ($aliases as $old => $news) {
                if (in_array($old, $owned, true)) {
                    $names = array_merge($names, $news);
                }
            }
            $restore[$user->id] = array_values(array_unique($names));
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($keepIds, $keepNames, $users, $restore) {
            \Illuminate\Support\Facades\DB::table('permission_user')
                ->whereNotIn('permission_id', $keepIds)
                ->delete();

            Permission::whereNotIn('id', $keepIds)->delete();

            $allIds = Permission::whereIn('name', $keepNames)->pluck('id');
            $byName = Permission::whereIn('name', $keepNames)->get()->keyBy('name');

            foreach ($users as $user) {
                if ($user->role === 'admin') {
                    $user->permissions()->sync($allIds->all());
                    continue;
                }
                $ids = [];
                foreach ($restore[$user->id] ?? [] as $name) {
                    if ($byName->has($name)) {
                        $ids[] = $byName->get($name)->id;
                    }
                }
                $ids = array_values(array_unique($ids));
                $user->permissions()->sync($ids);
            }
        });

        return [
            'kept' => count($keepNames),
            'users' => $users->count(),
        ];
    }

    public static function syncLegacyAssignments(bool $dryRun = false): array
    {
        if ($dryRun) {
            self::ensureActionPermissions();

            return ['attached' => 0, 'users' => 0, 'dry_run' => true];
        }

        return self::rebuildFromScratch();
    }
}
