<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payroll_payments') && !Schema::hasColumn('payroll_payments', 'meal_allowance_lyd')) {
            Schema::table('payroll_payments', function (Blueprint $table) {
                $table->decimal('meal_allowance_lyd', 12, 2)->default(0)->after('paid_amount_lyd');
            });
        }

        if (Schema::hasTable('external_payroll_logs') && !Schema::hasColumn('external_payroll_logs', 'meal_allowance_lyd')) {
            Schema::table('external_payroll_logs', function (Blueprint $table) {
                $table->decimal('meal_allowance_lyd', 12, 2)->default(0)->after('net_salary_in_usd');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('payroll_payments', 'meal_allowance_lyd')) {
            Schema::table('payroll_payments', function (Blueprint $table) {
                $table->dropColumn('meal_allowance_lyd');
            });
        }

        if (Schema::hasColumn('external_payroll_logs', 'meal_allowance_lyd')) {
            Schema::table('external_payroll_logs', function (Blueprint $table) {
                $table->dropColumn('meal_allowance_lyd');
            });
        }
    }
};
