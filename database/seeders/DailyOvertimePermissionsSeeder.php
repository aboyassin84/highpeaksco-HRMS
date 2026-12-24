<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;

class DailyOvertimePermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'تسجيل الإضافي اليومي', 'group_name' => 'الإضافي اليومي'],
            ['name' => 'مراجعة الإضافي اليومي', 'group_name' => 'الإضافي اليومي'],
            ['name' => 'اعتماد الإضافي اليومي', 'group_name' => 'الإضافي اليومي'],
            ['name' => 'تعديل اعتماد الإضافي اليومي', 'group_name' => 'الإضافي اليومي'],
            ['name' => 'تطبيق الإضافي اليومي', 'group_name' => 'الإضافي اليومي'],
        ];

        foreach ($rows as $row) {
            $permission = Permission::query()->firstOrCreate(
                ['name' => $row['name']],
                ['group_name' => $row['group_name']]
            );
            if ($permission->group_name !== $row['group_name']) {
                $permission->update(['group_name' => $row['group_name']]);
            }
        }

        $this->grant('تسجيل الإضافي اليومي', ['تقرير الإضافي والمكافآت', 'التوظيف والمتابعة']);
        $this->grant('مراجعة الإضافي اليومي', ['اعتماد الإضافي اليومي', 'تعديل اعتماد الإضافي اليومي', 'تطبيق الإضافي اليومي', 'اعتماد الاضافي', 'طباعة المرتبات']);
        $this->grant('اعتماد الإضافي اليومي', ['اعتماد الاضافي', 'طباعة المرتبات', 'الحسابات والمرتبات']);
        $this->grant('تعديل اعتماد الإضافي اليومي', ['مدير الشؤون الادارية']);
        $this->grant('تطبيق الإضافي اليومي', ['مدير الشؤون الادارية', 'طباعة المرتبات']);
    }

    private function grant(string $permissionName, array $fromPermissionNames): void
    {
        $permission = Permission::query()->where('name', $permissionName)->first();
        if (!$permission) {
            return;
        }

        $userIds = User::query()->where('role', 'admin')->pluck('id');
        foreach ($fromPermissionNames as $name) {
            $source = Permission::query()->where('name', $name)->first();
            if (!$source) {
                continue;
            }
            $userIds = $userIds->merge($source->users()->pluck('users.id'));
        }

        $ids = $userIds->unique()->filter()->values()->all();
        if ($ids !== []) {
            $permission->users()->syncWithoutDetaching($ids);
        }
    }
}
