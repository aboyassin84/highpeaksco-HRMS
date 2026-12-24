<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('leave_passes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shift_id')->constrained()->cascadeOnDelete();

            // ✅ تم الاستغناء عن manager_id واستبداله باسم نصي
            $table->string('manager_name')->comment('اسم مدير الإذن (يدوي)');

            $table->string('leave_type')->comment('mission, early_departure, emergency, personal');
            $table->time('start_time');
            $table->time('end_time');
            $table->time('actual_return_time')->nullable()->comment('وقت العودة الفعلي');
            $table->boolean('is_committed')->nullable()->comment('هل التزم بالعودة؟');
            $table->text('reason')->comment('سبب الانصراف');
            $table->text('notes')->nullable()->comment('ملاحظات إضافية');

            $table->timestamps();

            // ✅ إنشاء فهارس لتحسين الأداء — داخل الـ Closure!
            $table->index('project_id');
            $table->index('employee_id');
            $table->index(['created_at', 'employee_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('leave_passes');
    }
};