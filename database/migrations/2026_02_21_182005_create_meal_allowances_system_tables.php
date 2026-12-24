<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // جدول تسجيل بدل الإعاشة
        Schema::create('meal_allowances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date');
            $table->decimal('amount', 10, 2);
            $table->boolean('is_paid')->default(false);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['employee_id', 'date']);
            $table->index(['project_id', 'date']);
            $table->index('is_paid');
        });

        // جدول عمليات الصرف
        Schema::create('meal_allowance_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->date('from_date');
            $table->date('to_date');
            $table->integer('total_days');
            $table->decimal('total_amount', 10, 2);
            $table->integer('employee_count');
            $table->enum('payment_method', ['cash', 'bank','mixed']);
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('paid_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            

            $table->index(['from_date', 'to_date']);
            $table->index('project_id');
        });

        // جدول وسيط لربط الصرف بالموظفين
        Schema::create('meal_allowance_payment_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')
                  ->constrained('meal_allowance_payments')
                  ->cascadeOnDelete();

            $table->foreignId('allowance_id')
                  ->constrained('meal_allowances')
                  ->cascadeOnDelete();

            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->decimal('amount', 10, 2);
            $table->string('payment_method')->default('cash')->comment('طريقة الصرف (cash/bank)');
     

            $table->unique(['payment_id', 'allowance_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_allowance_payment_details');
        Schema::dropIfExists('meal_allowance_payments');
        Schema::dropIfExists('meal_allowances');
    }
};
