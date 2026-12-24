<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portal_salary_release', function (Blueprint $table) {
            if (!Schema::hasColumn('portal_salary_release', 'generated_at')) {
                $table->timestamp('generated_at')->nullable()->after('created_by');
            }
            if (!Schema::hasColumn('portal_salary_release', 'generated_by')) {
                $table->unsignedBigInteger('generated_by')->nullable()->after('generated_at');
            }
            if (!Schema::hasColumn('portal_salary_release', 'employee_count')) {
                $table->unsignedInteger('employee_count')->default(0)->after('generated_by');
            }
        });

        Schema::create('portal_payroll_previews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portal_salary_release_id')
                ->constrained('portal_salary_release')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('project_id');
            $table->date('month');
            $table->string('employee_name');
            $table->decimal('net_salary', 12, 2)->default(0);
            $table->string('currency', 3)->default('LYD');
            $table->json('payload');
            $table->timestamps();

            $table->unique(
                ['employee_id', 'project_id', 'month'],
                'ppp_employee_project_month_unique'
            );
            $table->index(['project_id', 'month'], 'ppp_project_month_idx');
            $table->index('employee_id', 'ppp_employee_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_payroll_previews');

        Schema::table('portal_salary_release', function (Blueprint $table) {
            if (Schema::hasColumn('portal_salary_release', 'employee_count')) {
                $table->dropColumn('employee_count');
            }
            if (Schema::hasColumn('portal_salary_release', 'generated_by')) {
                $table->dropColumn('generated_by');
            }
            if (Schema::hasColumn('portal_salary_release', 'generated_at')) {
                $table->dropColumn('generated_at');
            }
        });
    }
};
