<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('payroll_approvals', function (Blueprint $table) {
            if (!Schema::hasColumn('payroll_approvals', 'scope')) {
                $table->string('scope', 20)->default('full')->after('status');
            }
            if (!Schema::hasColumn('payroll_approvals', 'batch_no')) {
                $table->unsignedInteger('batch_no')->default(1)->after('scope');
            }
        });

        Schema::table('payroll_approvals', function (Blueprint $table) {
            $table->dropUnique(['month', 'project_id']);
        });

        Schema::table('payroll_approvals', function (Blueprint $table) {
            $table->unique(['month', 'project_id', 'batch_no'], 'payroll_approvals_month_project_batch_unique');
        });
    }

    public function down()
    {
        Schema::table('payroll_approvals', function (Blueprint $table) {
            $table->dropUnique('payroll_approvals_month_project_batch_unique');
        });

        Schema::table('payroll_approvals', function (Blueprint $table) {
            $table->unique(['month', 'project_id']);
            $table->dropColumn(['scope', 'batch_no']);
        });
    }
};
