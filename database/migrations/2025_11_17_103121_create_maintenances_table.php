<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->date('maintenance_date');
            $table->enum('maintenance_type', ['دورية', 'وقائية', 'طارئة', 'إصلاح', 'تغيير زيت', 'تغيير إطارات', 'فحص فني', 'صيانة كهرباء', 'صيانة ميكانيكا', 'تنظيف و غسيل'])->default('دورية'); 
            $table->text('description');
            $table->decimal('total_cost', 10, 2)->default(0);
            $table->decimal('labor_cost', 10, 2)->default(0);
            $table->decimal('parts_cost', 10, 2)->default(0);
            $table->integer('mileage');
            $table->date('next_maintenance_date')->nullable();
            $table->integer('next_maintenance_km')->nullable();
            $table->string('technician')->nullable();
            $table->text('notes')->nullable();
            $table->json('images')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // فهارس لتحسين الأداء
            $table->index('maintenance_date');
            $table->index('maintenance_type');
            $table->index('next_maintenance_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('maintenances');
    }
};