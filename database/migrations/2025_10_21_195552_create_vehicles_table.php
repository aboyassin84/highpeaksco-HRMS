<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم السيارة
            $table->string('type'); // نوع السيارة: heavy / light
            $table->string('plate_number')->unique(); // رقم اللوحة
            $table->string('model'); // الموديل
            $table->integer('year'); // سنة الصنع
            $table->string('color')->nullable(); // اللون
            $table->string('photo')->nullable(); // صورة السيارة
            $table->string('chassis_number')->unique()->nullable(); // رقم الشاسيه
            $table->string('engine_number')->unique()->nullable(); // رقم الموتور
            $table->string('fuel_type')->default('petrol'); // نوع الوقود
            $table->decimal('fuel_consumption', 8, 2)->nullable(); // استهلاك الوقود
            $table->integer('mileage')->default(0); // عدد الكيلومترات
            $table->string('status')->default('active'); // الحالة: active, maintenance, out_of_service
            $table->string('current_location')->nullable();
            $table->text('specifications')->nullable(); // المواصفات
            $table->text('notes')->nullable(); // ملاحظات
            $table->decimal('load_capacity', 8, 2)->nullable(); // قدرة التحميل (للنقلات الثقيلة)
            $table->string('insurance_number')->nullable(); // رقم التأمين
            $table->date('insurance_expiry')->nullable(); // تاريخ انتهاء التأمين
            $table->string('registration_number')->nullable(); // رقم التسجيل
            $table->date('registration_expiry')->nullable(); // تاريخ انتهاء التسجيل
            $table->date('last_maintenance_date')->nullable(); // تاريخ آخر صيانة
            $table->date('next_maintenance_date')->nullable(); // تاريخ الصيانة القادمة
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vehicles');
    }
};