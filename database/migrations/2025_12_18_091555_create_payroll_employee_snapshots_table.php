<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payroll_employee_snapshots', function (Blueprint $table) {
            $table->id();

            // الربط بجدول الاعتماد
            $table->foreignId('payroll_approval_id')
                ->constrained('payroll_approvals')
                ->cascadeOnDelete();

            // الموظف
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            // الشهر
            $table->date('month');

            // ===== بيانات الموظف وقت الاعتماد =====
            $table->string('employee_name');
            $table->string('department_name')->nullable();
            $table->string('project_name')->nullable();

            // الحالة
            $table->boolean('is_active')->default(true);
            $table->string('currency', 3); // LYD | USD
            $table->boolean('excluded_from_payroll')->default(false);

            // الحضور
            $table->integer('attendance_days')->default(0);
            $table->integer('absence_days')->default(0);
            $table->date('last_attendance_date')->nullable();
            $table->date('hire_date')->nullable();

            // ===== القيم المالية الأصلية =====
            $table->decimal('base_salary', 12, 2)->default(0);
            $table->decimal('original_base_salary', 12, 2)->default(0);
            $table->decimal('total_allowances', 12, 2)->default(0);
            $table->decimal('total_penalties', 12, 2)->default(0);
            $table->decimal('total_advances', 12, 2)->default(0);
            $table->decimal('total_bonuses', 12, 2)->default(0);
            $table->decimal('meal_allowance', 12, 2)->default(0)->after('total_bonuses');
            // قيمة بدل الإعاشة بالدينار الليبي (بعد التحويل إن وجد)
            $table->decimal('meal_allowance_in_lyd', 12, 2)->default(0)->after('meal_allowance');
            // قيمة الوجبة اليومية (مثلاً 20 LYD أو 2.5 USD)
            $table->decimal('meal_amount_per_day', 10, 2)->default(0)->after('meal_allowance_in_lyd');
            // عدد أيام الحضور الفعلية التي استحق عنها بدل الإعاشة
            $table->integer('actual_attendance_days_for_meal')->default(0)->after('meal_amount_per_day');
            $table->decimal('net_salary', 12, 2)->default(0);

            // ===== القيم المحولة إلى LYD =====
            $table->decimal('base_salary_in_lyd', 12, 2)->default(0);
            $table->decimal('total_allowances_in_lyd', 12, 2)->default(0);
            $table->decimal('total_penalties_in_lyd', 12, 2)->default(0);
            $table->decimal('total_advances_in_lyd', 12, 2)->default(0);
            $table->decimal('total_bonuses_in_lyd', 12, 2)->default(0);
            $table->decimal('net_salary_in_lyd', 12, 2)->default(0);

            // ===== Snapshots JSON =====
            $table->json('leave_details')->nullable();
            $table->json('penalties_details')->nullable();
            $table->json('bonuses_details')->nullable();
            $table->json('allowances_details')->nullable();
            $table->json('advances_details')->nullable();
            $table->json('snapshot_data')->nullable();

            // ملاحظات
            $table->text('notes')->nullable();

            $table->timestamps();

            // ===== Indexes =====
            $table->unique(
                ['payroll_approval_id', 'employee_id'],
                'pes_approval_employee_unique'
            );

            $table->index('employee_id', 'pes_employee_idx');
            $table->index('month', 'pes_month_idx');
            $table->index('payroll_approval_id', 'pes_approval_idx');
            $table->index(['employee_id', 'month'], 'pes_employee_month_idx');
            $table->index('currency', 'pes_currency_idx');
            $table->index('is_active', 'pes_active_idx');
            $table->index('excluded_from_payroll', 'pes_excluded_idx');
        });
    }

    public function down()
    {
        Schema::dropIfExists('payroll_employee_snapshots');
    }
};
