<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('general_deductions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الخصم (مثال: غياب جماعي، عطلة رسمية، إلخ)
            $table->enum('target_type', ['all', 'project', 'department', 'employee']); // نوع المستهدف
            $table->unsignedBigInteger('target_id')->nullable(); // project_id, department_id, أو employee_id
            $table->enum('deduction_type', ['percentage', 'fixed']); // نسبة مئوية أو قيمة ثابتة
            $table->decimal('deduction_value', 10, 2); // النسبة (مثل 50) أو القيمة (مثل 500)
            $table->string('month'); // الشهر المطبق عليه (مثال: 2026-05)
            $table->text('reason')->nullable(); // سبب الخصم
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // فهرسة للبحث السريع
            $table->index(['month', 'target_type', 'target_id']);
            $table->index('is_active');
        });
    }

    public function down()
    {
        Schema::dropIfExists('general_deductions');
    }
};