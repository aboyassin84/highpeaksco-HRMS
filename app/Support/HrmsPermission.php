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
}
