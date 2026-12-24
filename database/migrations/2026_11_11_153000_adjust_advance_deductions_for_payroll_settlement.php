<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $foreignName = collect(DB::select('
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = ?
              AND COLUMN_NAME = ?
              AND REFERENCED_TABLE_NAME IS NOT NULL
        ', ['advance_deductions', 'payroll_id']))->pluck('CONSTRAINT_NAME')->first();

        if ($foreignName) {
            Schema::table('advance_deductions', function (Blueprint $table) use ($foreignName) {
                $table->dropForeign($foreignName);
            });
        }

        DB::statement('ALTER TABLE advance_deductions MODIFY payroll_id BIGINT UNSIGNED NULL');

        Schema::table('advance_deductions', function (Blueprint $table) {
            $table->foreign('payroll_id')
                ->references('id')
                ->on('payrolls')
                ->nullOnDelete();
        });

        $indexes = collect(DB::select('SHOW INDEX FROM advance_deductions'))
            ->pluck('Key_name')
            ->all();
        if (!in_array('advance_deductions_advance_month_unique', $indexes, true)) {
            Schema::table('advance_deductions', function (Blueprint $table) {
                $table->unique(['advance_id', 'month'], 'advance_deductions_advance_month_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::table('advance_deductions', function (Blueprint $table) {
            $table->dropUnique('advance_deductions_advance_month_unique');
            $table->dropForeign(['payroll_id']);
        });

        DB::statement('ALTER TABLE advance_deductions MODIFY payroll_id BIGINT UNSIGNED NOT NULL');

        Schema::table('advance_deductions', function (Blueprint $table) {
            $table->foreign('payroll_id')->references('id')->on('payrolls')->cascadeOnDelete();
        });
    }
};
