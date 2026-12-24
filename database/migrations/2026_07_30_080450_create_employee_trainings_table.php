// database/migrations/xxxx_xx_xx_create_employee_trainings_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employee_trainings', function (Blueprint $table) {
            $table->id();
            
            // الموظف
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            
            // حالة التعيين: معين ثابت أو تحت التدريب
            $table->enum('employment_type', ['permanent', 'training'])->default('training');
            
            // مدة التدريب بالأشهر (1, 2, 3)
            $table->integer('training_duration_months')->default(3);
            
            // تاريخ التعيين (تاريخ البدء)
            $table->date('hire_date');
            
            // تاريخ انتهاء التدريب (يتحسب تلقائياً)
            $table->date('training_end_date')->nullable();
            
            // ملاحظات
            $table->text('notes')->nullable();
            
            // من أضاف السجل
            $table->foreignId('created_by')->nullable()->constrained('users');
            
            $table->timestamps();
            
            // فهرس للبحث السريع
            $table->index(['employee_id', 'employment_type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('employee_trainings');
    }
};