<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOilSystemTables extends Migration
{
    public function up()
    {
        // جدول المخزون (زيوت + فلاتر)
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الصنف (زيت 20w50، فلتر زيت، فلتر هواء)
            $table->enum('type', ['oil', 'filter']); // نوع الصنف: زيت أو فلتر
            $table->string('category')->nullable(); // للزيت: 20w50, 10w40، للفلتر: زيت، هواء
            $table->decimal('quantity', 10, 2); // الكمية (باللتر للزيت، بالعدد للفلاتر)
            $table->decimal('minimum_quantity', 10, 2)->default(0); // الحد الأدنى
            $table->string('unit')->default('لتر'); // وحدة القياس
              $table->integer('maintenance_interval')->nullable()->after('unit')->comment('المسافة بين كل صرف وآخر (كيلومتر) - خاص بالزيوت فقط');
            $table->timestamps();
        });

        // جدول صرف الزيوت والفلاتر
        Schema::create('dispenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_item_id')->constrained('inventory_items')->onDelete('restrict');
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('restrict');
            $table->decimal('quantity', 10, 2); // كمية الصرف
            $table->integer('current_mileage'); // عدد الكيلومترات
            $table->date('dispense_date');
            
            // الشخص المستلم (موظف أو مدير)
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('board_member_id')->nullable();
            
            // ملاحظات إضافية
            $table->boolean('is_filter_dispense')->default(false); // هل هو صرف فلتر؟
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            // فهارس للبحث السريع
            $table->index('dispense_date');
            $table->index('vehicle_id');
            $table->index('inventory_item_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dispenses');
        Schema::dropIfExists('inventory_items');
    }
}