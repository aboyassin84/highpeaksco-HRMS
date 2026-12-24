<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('annual_leave_balances', function (Blueprint $table) {
            $table->id();
            
            // العلاقات
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            
            // تواريخ فترة الاستحقاق
            $table->date('start_date');                    // تاريخ بداية فترة الاستحقاق
            $table->date('end_date')->nullable();          // تاريخ نهاية فترة الاستحقاق
            
            // أرصدة الإجازات
            $table->decimal('total_earned', 8, 2);         // إجمالي الأيام المستحقة
            $table->decimal('used_days', 8, 2)->default(0); // الأيام المستخدمة
            $table->decimal('remaining_days', 8, 2);        // الأيام المتبقية
            $table->decimal('settled_days', 8, 2)->default(0); // الأيام المسواة
            
            // بيانات التسوية
            $table->date('settlement_date')->nullable();    // تاريخ التسوية
            $table->decimal('settlement_amount', 10, 2)->nullable(); // قيمة التسوية
            $table->decimal('daily_rate', 10, 2)->nullable(); // قيمة اليوم الواحد عند التسوية
            
            // الحالة
            $table->boolean('is_settled')->default(false);  // هل تمت التسوية
            
            // ملاحظات
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // إندكسات للبحث السريع
            $table->index(['employee_id', 'start_date', 'end_date']);
            $table->index('is_settled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annual_leave_balances');
    }
};