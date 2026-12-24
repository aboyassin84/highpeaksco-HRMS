<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('device_assignments', function (Blueprint $table) {
            $table->string('assignee_type', 20)->default('employee')->after('employee_id');
            $table->string('external_name')->nullable()->after('assignee_type');
            $table->string('external_title')->nullable()->after('external_name');
            $table->text('assignment_reason')->nullable()->after('external_title');
        });

        Schema::table('device_assignments', function (Blueprint $table) {
            try {
                $table->dropForeign(['employee_id']);
            } catch (\Throwable $e) {
                // already dropped
            }
        });

        DB::statement('ALTER TABLE device_assignments MODIFY employee_id BIGINT UNSIGNED NULL');

        Schema::table('device_assignments', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('employees')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('device_assignments', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
        });

        DB::statement('ALTER TABLE device_assignments MODIFY employee_id BIGINT UNSIGNED NOT NULL');

        Schema::table('device_assignments', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->dropColumn(['assignee_type', 'external_name', 'external_title', 'assignment_reason']);
        });
    }
};
