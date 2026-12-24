<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // رمز الحاوية (مثل: CONT-001)
            $table->string('name');
            $table->enum('container_type', ['container', 'trailer'])->default('container');
            $table->text('description')->nullable();
            $table->string('barcode')->unique(); // باركود تلقائي
            $table->decimal('length', 8, 2)->nullable(); // الطول بالمتر
            $table->decimal('width', 8, 2)->nullable(); // العرض
            $table->decimal('height', 8, 2)->nullable(); // الارتفاع
            $table->string('type')->nullable(); // نوع الحاوية (مكتبي، سكني، إلخ)
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
            $table->boolean('has_bathroom')->default(false);
            $table->boolean('has_kitchen')->default(false);
            $table->integer('ac_units')->default(0); // عدد وحدات التكييف
            $table->timestamp('manufacture_date')->nullable(); // تاريخ التصنيع
            $table->string('manufacturer')->nullable(); // الشركة المصنعة
            $table->string('material')->nullable(); // مادة الصنع
            $table->decimal('weight', 8, 2)->nullable(); // الوزن بالطن
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['code', 'status', 'type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('containers');
    }
};