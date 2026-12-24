<?php

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('org_chart_nodes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('person_name')->nullable();
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('org_chart_nodes')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        if (!Schema::hasTable('permissions')) {
            return;
        }

        $attributes = [];
        if (Schema::hasColumn('permissions', 'group_name')) {
            $attributes['group_name'] = 'الموارد البشرية';
        }

        $permission = Permission::firstOrCreate(['name' => 'الهيكل الوظيفي'], $attributes);

        User::where('role', 'admin')->each(function (User $admin) use ($permission) {
            $admin->permissions()->syncWithoutDetaching([$permission->id]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('org_chart_nodes');

        if (!Schema::hasTable('permissions')) {
            return;
        }

        $permission = Permission::where('name', 'الهيكل الوظيفي')->first();
        if (!$permission) {
            return;
        }

        $permission->users()->detach();
        $permission->delete();
    }
};
