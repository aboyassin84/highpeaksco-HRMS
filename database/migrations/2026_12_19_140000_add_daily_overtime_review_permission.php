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

        $attributes = ['name' => 'مراجعة الإضافي اليومي'];
        if (Schema::hasColumn('permissions', 'group_name')) {
            $attributes['group_name'] = 'الإضافي اليومي';
        }

        $permission = Permission::query()->firstOrCreate(
            ['name' => 'مراجعة الإضافي اليومي'],
            $attributes
        );

        if (Schema::hasColumn('permissions', 'group_name') && $permission->group_name !== 'الإضافي اليومي') {
            $permission->update(['group_name' => 'الإضافي اليومي']);
        }

        $userIds = User::query()->where('role', 'admin')->pluck('id');
        foreach (['اعتماد الإضافي اليومي', 'تعديل اعتماد الإضافي اليومي', 'تطبيق الإضافي اليومي'] as $name) {
            $source = Permission::query()->where('name', $name)->first();
            if ($source) {
                $userIds = $userIds->merge($source->users()->pluck('users.id'));
            }
        }

        $ids = $userIds->unique()->filter()->values()->all();
        if ($ids !== []) {
            $permission->users()->syncWithoutDetaching($ids);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        $permission = Permission::query()->where('name', 'مراجعة الإضافي اليومي')->first();
        if (! $permission) {
            return;
        }

        $permission->users()->detach();
        $permission->delete();
    }
};
