<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generators', function (Blueprint $table) {
            $table->id();
            
            // معلومات أساسية
            $table->string('code')->unique()->comment('كود المولد');
            $table->string('name');
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            
            // المواصفات
            $table->string('type')->nullable()->comment('نوع المولد'); // بدل جدول منفصل
            $table->decimal('power_kw', 8, 2)->comment('القدرة بالكيلووات');
            $table->string('serial_number')->nullable();
            $table->string('chassis_number')->nullable();
            $table->string('manufacturer_country')->nullable()->comment('بلد الصنع');
            $table->string('color')->nullable();
            $table->enum('fuel_type', ['بنزين', 'ديزل', 'كهرباء', 'غاز'])->default('ديزل');
            
            // الخزان
            $table->boolean('has_tank')->default(false);
            $table->integer('tank_capacity')->nullable()->comment('سعة الخزان باللتر');
            
            // الحالة
            $table->enum('status', ['نشط', 'متوقف', 'تحت الصيانة'])->default('نشط');
            $table->enum('condition', ['جيد', 'مقبول', 'يحتاج صيانة', 'خارج الخدمة'])->default('جيد');
            
            // ساعات العمل (المطلوبة)
            $table->decimal('working_hours', 15, 2)->default(0)->comment('إجمالي ساعات العمل');
            $table->decimal('monthly_hours', 10, 2)->default(0)->comment('ساعات العمل الشهرية');
            
            // الموقع
            $table->string('location')->nullable();
            
            // التواريخ
            $table->date('purchase_date')->nullable();
            $table->date('warranty_expiry')->nullable();
            $table->date('last_maintenance')->nullable();
            $table->date('next_maintenance')->nullable();
            
            // ملاحظات
            $table->text('notes')->nullable();
            
            // حالة النشاط
            $table->boolean('is_active')->default(true);
            
            // المستخدم
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
            
            // فهارس
            $table->index('fuel_type');
            $table->index('status');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generators');
    }
};