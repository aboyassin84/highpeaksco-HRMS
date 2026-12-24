<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('daily_movement_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->date('alert_date')->default(now()->toDateString());
             $table->string('alert_type')->nullable();

            // ===== التبويب الأول: حضور وانصراف كامل =====
            $table->string('full_status')->nullable();
            $table->time('full_check_in')->nullable();
            $table->time('full_check_out')->nullable();
            $table->text('full_notes')->nullable(); 
            
            // ===== التبويب الثاني: انصراف فقط =====
            $table->string('check_out_status')->nullable();
            $table->time('check_out_time')->nullable();
            $table->text('check_out_notes')->nullable();
            
            // ===== التبويب الثالث: حضور فقط =====
            $table->string('check_in_status')->nullable();
            $table->time('check_in_time')->nullable();
            $table->text('check_in_notes')->nullable();
            
            // ===== حالة التنبيه =====
            $table->enum('status', ['pending', 'read'])->default('pending');
            $table->foreignId('read_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('read_at')->nullable();
            
            // ===== منشئ التنبيه =====
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            
            $table->timestamps();
            
            // ===== إندكسات للبحث السريع =====
            $table->index(['employee_id', 'alert_date']);
            $table->index(['project_id', 'alert_date']);
            $table->index('status');
            $table->index('created_by');
        });
    }

    public function down()
    {
        Schema::dropIfExists('daily_movement_alerts');
    }
};