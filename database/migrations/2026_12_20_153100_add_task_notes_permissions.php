<?php

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        $view = $this->ensure('ملاحظات');
        $manage = $this->ensure('إدارة الملاحظات');

        $allUserIds = User::query()->pluck('id')->all();
        if ($allUserIds !== [] && $view) {
            $view->users()->syncWithoutDetaching($allUserIds);
        }

        $managerIds = User::query()->where('role', 'admin')->pluck('id');
        $source = Permission::query()->where('name', 'إدارة المذكرات')->first();
        if ($source) {
            $managerIds = $managerIds->merge($source->users()->pluck('users.id'));
        }
        $ids = $managerIds->unique()->filter()->values()->all();
        if ($ids !== [] && $manage) {
            $manage->users()->syncWithoutDetaching($ids);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        foreach (['ملاحظات', 'إدارة الملاحظات'] as $name) {
            $permission = Permission::query()->where('name', $name)->first();
            if ($permission) {
                $permission->users()->detach();
                $permission->delete();
            }
        }
    }

    private function ensure(string $name): ?Permission
    {
        $attributes = ['name' => $name];
        if (Schema::hasColumn('permissions', 'group_name')) {
            $attributes['group_name'] = 'الملاحظات';
        }

        $permission = Permission::query()->firstOrCreate(['name' => $name], $attributes);
        if (Schema::hasColumn('permissions', 'group_name') && $permission->group_name !== 'الملاحظات') {
            $permission->update(['group_name' => 'الملاحظات']);
        }

        return $permission;
    }
};
