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
        Schema::create('annual_leave_transactions', function (Blueprint $table) {
            $table->id();
            
            // العلاقات
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('annual_leave_balance_id')->constrained('annual_leave_balances')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            
            // نوع الحركة
            $table->enum('type', ['earned', 'used', 'settled', 'carried_over'])
                  ->comment('earned: إستحقاق, used: استخدام, settled: تسوية, carried_over: ترحيل');
            
            // تفاصيل الحركة
            $table->date('date');
            $table->decimal('days', 8, 2);
            $table->text('notes')->nullable();
            
            // بيانات إضافية للتسوية
            $table->decimal('amount', 10, 2)->nullable(); // المبلغ المالي (في حالة التسوية)
            $table->decimal('daily_rate', 10, 2)->nullable(); // قيمة اليوم (في حالة التسوية)
            
            $table->timestamps();
            
            // إندكسات للبحث السريع
            $table->index(['employee_id', 'date']);
            $table->index('type');
            $table->index('annual_leave_balance_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annual_leave_transactions');
    }
};