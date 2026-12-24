<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // جدول الخلاطات
        Schema::create('mixers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // باركود تلقائي
            $table->string('name');
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('type'); // نوع الخلاطة
            $table->string('manufacturer_country')->nullable();
            $table->boolean('is_mobile')->default(true); // ثابتة أم متنقلة
            $table->json('cement_tanks')->nullable(); // خزانات الاسمنت
            $table->json('water_tanks')->nullable(); // خزانات الماء
            $table->boolean('has_compressor')->default(false);
            $table->integer('compressor_capacity')->nullable(); // سعة الكمبرسور
            $table->string('status')->default('نشط'); // نشط، متوقف، تحت الصيانة
            $table->string('condition')->default('جيد'); // جيد، مقبول، يحتاج صيانة
            $table->text('location')->nullable();
            $table->date('installation_date')->nullable();
            $table->date('warranty_expiry')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });

        // جدول صور الخلاطات
        Schema::create('mixer_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mixer_id')->constrained('mixers')->onDelete('cascade');
            $table->string('image_path');
            $table->boolean('is_primary')->default(false);
            $table->string('caption')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mixer_images');
        Schema::dropIfExists('mixers');
    }
};
