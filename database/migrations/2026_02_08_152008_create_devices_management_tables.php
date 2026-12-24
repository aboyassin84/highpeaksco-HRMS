<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. جدول الأجهزة (دمج مع المشروع)
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الجهاز
            $table->enum('type', ['laptop', 'desktop', 'all_in_one', 'printer', 'other']);
            $table->string('brand');
            $table->string('model')->nullable();
            $table->string('serial_number')->unique();
            $table->foreignId('project_id')->nullable()->constrained()->onDelete('set null');
            
            // المواصفات الأساسية
            $table->text('specifications')->nullable(); // يمكن أن يكون JSON أو نص بسيط
            
            // حالة الجهاز
            $table->foreignId('current_employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->date('assignment_date')->nullable(); // تاريخ التعيين الحالي
            $table->date('return_date')->nullable(); // تاريخ التسليم الأخير
            
            $table->enum('status', ['available', 'assigned', 'maintenance'])->default('available');
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('processor', 255)->nullable();
        $table->string('ram', 100)->nullable();
        $table->string('storage', 100)->nullable();
        $table->string('graphics', 100)->nullable();
        $table->string('screen', 100)->nullable();
        $table->enum('printer_type', ['laser', 'inkjet'])->nullable();
        $table->enum('printer_color', ['color', 'monochrome'])->nullable();
        

 
        $table->boolean('has_tripod')->default(false);
        $table->boolean('has_prism')->default(false);
        $table->string('accessories')->nullable();

        
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 2. جدول التعيينات التاريخي
        Schema::create('device_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->date('assignment_date');
            $table->date('return_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['device_id', 'assignment_date']);
        });

        // 3. جدول صور الأجهزة
        Schema::create('device_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->onDelete('cascade');
            $table->string('image_path');
            $table->string('image_name');
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_images');
        Schema::dropIfExists('device_assignments');
        Schema::dropIfExists('devices');
    }
};