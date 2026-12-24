<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payroll_approvals', function (Blueprint $table) {
            $table->id();

            // الشهر المعتمد (نخزن أول يوم في الشهر)
            $table->date('month');

            // المشروع
            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            // الإجماليات المالية
            $table->decimal('total_base_salary', 15, 2)->default(0);
            $table->decimal('total_allowances', 15, 2)->default(0);
            $table->decimal('total_penalties', 15, 2)->default(0);
            $table->decimal('total_advances', 15, 2)->default(0);
            $table->decimal('total_bonuses', 15, 2)->default(0);
            $table->decimal('total_meal_allowance', 15, 2)->default(0);

            $table->decimal('net_salary', 15, 2)->default(0);

            // تفصيل العملات قبل التحويل
            $table->json('currency_breakdown')->nullable();

            // تفصيل العملات بعد التحويل إلى LYD
            $table->json('currency_breakdown_lyd')->nullable();

            // سعر الصرف المستخدم
            $table->decimal('exchange_rate', 10, 4)->nullable();
            
            // ⭐⭐ إضافة الحقل المفقود
            $table->boolean('has_exchange_rate')->default(true);
            
            
            // الإحصائيات
            $table->integer('employee_count')->default(0);
            $table->integer('active_employee_count')->default(0);
            $table->integer('inactive_employee_count')->default(0);
            $table->integer('excluded_count')->default(0);
            
            
            // معلومات الاعتماد
            $table->foreignId('approved_by')
                ->constrained('users');

            $table->timestamp('approved_at')->nullable();

            // الحالة
            $table->enum('status', ['draft', 'approved'])->default('draft');

            // ملاحظات
            $table->text('notes')->nullable();

            $table->timestamps();

            // منع تكرار اعتماد نفس المشروع في نفس الشهر
            $table->unique(['month', 'project_id']);

            // فهارس
            $table->index('month');
            $table->index('project_id');
            $table->index('status');
            $table->index('approved_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('payroll_approvals');
    }
};
