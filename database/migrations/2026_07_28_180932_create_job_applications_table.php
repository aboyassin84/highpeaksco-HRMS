<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();

            // البيانات الأساسية (أعمدة منفصلة للبحث السريع)
            $table->string('full_name');
            $table->string('national_id')->unique();
            $table->string('phone');
            $table->string('email')->nullable();

            // جميع البيانات كـ JSON
            $table->json('personal_data')->nullable();
            $table->json('qualification_data')->nullable();
            $table->json('experience_data')->nullable();
            $table->json('employment_data')->nullable();
            $table->json('additional_data')->nullable();

            // الملفات
            $table->json('attachments')->nullable();
            $table->string('signed_form_path')->nullable(); // استمارة التوظيف الموقعة

            // ✅ الحالات الجديدة (4 حالات فقط)
            $table->enum('status', [
                'جديد',
                'في انتظار المستندات',
                'تم استلام المستندات',
                'تم التعيين',
            ])->default('جديد');

            // الربط مع النظام
            $table->foreignId('employee_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();

            $table->foreignId('project_id')
                ->nullable()
                ->constrained('projects')
                ->nullOnDelete();

            $table->foreignId('shift_id')
                ->nullable()
                ->constrained('shifts')
                ->nullOnDelete();

            // التواريخ
            $table->date('application_date')->nullable();
            $table->date('hire_date')->nullable();

            // ملاحظات
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // الفهارس
            $table->index('full_name');
            $table->index('national_id');
            $table->index('phone');
            $table->index('status');
            $table->index('created_at');
            $table->index('project_id');
            $table->index('shift_id');
            $table->index('department_id');
            $table->index('employee_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};