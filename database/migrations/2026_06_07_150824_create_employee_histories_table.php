<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('change_type'); // salary_change, project_change, department_change, status_change, work_return
            $table->string('field_name')->nullable(); // base_salary, project_id, department_id, is_active
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->text('old_data')->nullable(); // لتخزين البيانات القديمة كـ JSON
            $table->text('new_data')->nullable(); // لتخزين البيانات الجديدة كـ JSON
            $table->text('reason')->nullable(); // سبب التغيير
            $table->foreignId('changed_by')->constrained('users');
            $table->date('change_date');
            $table->timestamps();
            
            // فهارس للبحث السريع
            $table->index(['employee_id', 'change_type']);
            $table->index('change_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_histories');
    }
};