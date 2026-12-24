<?php

use App\Support\ViewOnly;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        ViewOnly::ensurePermission();
    }

    public function down(): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('permissions')) {
            return;
        }

        $permission = \App\Models\Permission::where('name', ViewOnly::PERMISSION)->first();
        if (!$permission) {
            return;
        }

        $permission->users()->detach();
        $permission->delete();
        \Illuminate\Support\Facades\Cache::forget('hrms.permission.view_only');
    }
};
