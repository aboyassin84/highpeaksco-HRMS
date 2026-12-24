<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;

class BatchApprovalPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'الاعتماد الجزئي', 'group_name' => 'الاعتماد الجزئي'],
            ['name' => 'اعتماد دفعة', 'group_name' => 'الاعتماد الجزئي'],
            ['name' => 'اعتمادات الدفعات', 'group_name' => 'الاعتماد الجزئي'],
            ['name' => 'طباعة الاعتماد الجزئي', 'group_name' => 'الاعتماد الجزئي'],
            ['name' => 'الحذف المعلق', 'group_name' => 'الحذف'],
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

        $this->grant('الاعتماد الجزئي', ['طباعة المرتبات', 'الحسابات والمرتبات']);
        $this->grant('اعتماد دفعة', ['طباعة المرتبات']);
        $this->grant('اعتمادات الدفعات', ['طباعة المرتبات']);
        $this->grant('طباعة الاعتماد الجزئي', ['طباعة المرتبات']);
        $this->grant('الحذف المعلق', ['مدير الشؤون الادارية']);
    }

    private function grant(string $permissionName, array $fromPermissionNames): void
    {
        $permission = Permission::query()->where('name', $permissionName)->first();
        if (! $permission) {
            return;
        }

        $userIds = User::query()->where('role', 'admin')->pluck('id');
        foreach ($fromPermissionNames as $name) {
            $source = Permission::query()->where('name', $name)->first();
            if (! $source) {
                continue;
            }
            $userIds = $userIds->merge($source->users()->pluck('users.id'));
        }

        $ids = $userIds->unique()->filter()->values()->all();
        if ($ids !== []) {
            $permission->users()->syncWithoutDetaching($ids);
        }
    }
};
