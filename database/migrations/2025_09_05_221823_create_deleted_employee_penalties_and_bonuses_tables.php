<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * إنشاء جداول السجلات المحذوفة
     */
    public function up(): void
    {
        // 1. أولاً: إنشاء جدول الخصومات المحذوفة
        Schema::create('deleted_employee_penalties', function (Blueprint $table) {
            // الأعمدة الأساسية
            $table->id(); // معرف فريد للسجل المحذوف
            $table->unsignedBigInteger('original_id')->nullable()->comment('المعرف الأصلي للسجل قبل الحذف');
            $table->unsignedBigInteger('employee_id')->comment('المعرف المرتبط بالموظف');
            $table->unsignedBigInteger('penalty_id')->nullable()->comment('المعرف المرتبط بنوع الخصم');
            $table->unsignedBigInteger('attendance_id')->nullable()->comment('المعرف المرتبط بسجل الحضور');
            $table->decimal('amount', 10, 2)->comment('قيمة الخصم');
            $table->date('applied_date')->comment('تاريخ تطبيق الخصم');
            $table->text('notes')->nullable()->comment('ملاحظات على الخصم');
            $table->unsignedBigInteger('deleted_by')->comment('المستخدم الذي قام بالحذف');
            $table->timestamp('deleted_at')->comment('تاريخ ووقت الحذف');
            $table->text('deletion_reason')->nullable()->comment('سبب الحذف');
            $table->timestamps(); // created_at و updated_at تلقائياً
            
            // الفهارس لتحسين أداء الاستعلامات
            $table->index('deleted_at');
            $table->index('employee_id');
            $table->index('deleted_by');
            $table->index('original_id');
        });

        // 2. ثانياً: إنشاء جدول المكافآت المحذوفة
        Schema::create('deleted_employee_bonuses', function (Blueprint $table) {
            // الأعمدة الأساسية
            $table->id(); // معرف فريد للسجل المحذوف
            $table->unsignedBigInteger('original_id')->nullable()->comment('المعرف الأصلي للسجل قبل الحذف');
            $table->unsignedBigInteger('employee_id')->comment('المعرف المرتبط بالموظف');
            $table->enum('bonus_type', ['overtime', 'holiday', 'manual'])->comment('نوع المكافأة');
            $table->unsignedBigInteger('attendance_id')->nullable()->comment('المعرف المرتبط بسجل الحضور');
            $table->decimal('amount', 10, 2)->comment('قيمة المكافأة');
            $table->date('applied_date')->comment('تاريخ تطبيق المكافأة');
            $table->text('notes')->nullable()->comment('ملاحظات على المكافأة');
            $table->unsignedBigInteger('deleted_by')->comment('المستخدم الذي قام بالحذف');
            $table->timestamp('deleted_at')->comment('تاريخ ووقت الحذف');
            $table->text('deletion_reason')->nullable()->comment('سبب الحذف');
            $table->timestamps(); // created_at و updated_at تلقائياً
            
            // الفهارس لتحسين أداء الاستعلامات
            $table->index('deleted_at');
            $table->index('employee_id');
            $table->index('deleted_by');
            $table->index('original_id');
        });

        // 3. ثالثاً: إضافة المفاتيح الخارجية بعد إنشاء الجداول
        // هذا يضمن أن الجداول المرجعية موجودة بالفعل
        
        // المفاتيح الخارجية لجدول الخصومات المحذوفة
        Schema::table('deleted_employee_penalties', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('deleted_by')->references('id')->on('users')->onDelete('cascade');
            
            // هذه المفاتيح تكون nullable لأنها قد لا تكون موجودة دائماً
            if (Schema::hasTable('penalties')) {
                $table->foreign('penalty_id')->references('id')->on('penalties')->onDelete('set null');
            }
            
            if (Schema::hasTable('attendances')) {
                $table->foreign('attendance_id')->references('id')->on('attendances')->onDelete('set null');
            }
        });

        // المفاتيح الخارجية لجدول المكافآت المحذوفة
        Schema::table('deleted_employee_bonuses', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('deleted_by')->references('id')->on('users')->onDelete('cascade');
            
            // هذا المفتاح يكون nullable لأنه قد لا يكون موجوداً دائماً
            if (Schema::hasTable('attendances')) {
                $table->foreign('attendance_id')->references('id')->on('attendances')->onDelete('set null');
            }
        });
    }

    /**
     * حذف الجداول في حالة التراجع عن الميجرايشن
     * الترتيب مهم هنا: يجب حذف الجداول الفرعية أولاً
     */
    public function down(): void
    {
        // أولاً: حذف المفاتيح الخارجية (إزالة العلاقات)
        Schema::table('deleted_employee_bonuses', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropForeign(['deleted_by']);
            $table->dropForeign(['attendance_id']);
        });

        Schema::table('deleted_employee_penalties', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropForeign(['deleted_by']);
            $table->dropForeign(['penalty_id']);
            $table->dropForeign(['attendance_id']);
        });

        // ثانياً: حذف الجداول (الترتيب العكسي للإنشاء)
        Schema::dropIfExists('deleted_employee_bonuses');
        Schema::dropIfExists('deleted_employee_penalties');
    }
};