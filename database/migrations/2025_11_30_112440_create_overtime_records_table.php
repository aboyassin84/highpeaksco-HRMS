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

        // إنشاء الجدول الجديد
        Schema::create('overtime_records', function (Blueprint $table) {
            $table->id();
            
            // العلاقات
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            
            // البيانات الأساسية
            $table->date('overtime_month');
            $table->boolean('has_bonus')->default(false);
            
            // ساعات الإضافي (للسجلات العادية)
            $table->decimal('regular_overtime_hours', 8, 2)->default(0);
            $table->decimal('special_overtime_hours', 8, 2)->default(0);
            $table->decimal('total_overtime_hours', 8, 2)->default(0);
            
            // بيانات المكافآت (للسجلات المميزة)
            $table->decimal('bonus_amount', 10, 2)->default(0);
            $table->enum('bonus_currency', ['LYD', 'USD'])->default('LYD');
            $table->text('bonus_reason')->nullable();
            
            // معرف فريد للمكافآت للسماح بالتكرار
            $table->string('bonus_unique_id')->nullable();
            
            // Timestamps
            $table->timestamps();
            
            // ✅ الحل الأبسط: مفتاح فريد واحد فقط مع bonus_unique_id
            $table->unique([
                'employee_id', 
                'project_id', 
                'overtime_month', 
                'has_bonus',
                'bonus_unique_id'
            ], 'unique_overtime_record');
            
            // فهارس للأداء
            $table->index(['employee_id', 'overtime_month']);
            $table->index(['project_id', 'overtime_month']);
            $table->index(['has_bonus', 'overtime_month']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('overtime_records');
    }
};