<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('external_payroll_logs', function (Blueprint $table) {
            $table->id();
            $table->string('month'); // Y-m format
            $table->string('month_name');
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_name');
            $table->string('employee_status');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('project_id');
            $table->string('project_name');
            $table->decimal('net_salary', 15, 2);
            $table->string('currency', 3);
            $table->decimal('net_salary_in_lyd', 15, 2);
            $table->decimal('net_salary_in_usd', 15, 2)->nullable();
            $table->boolean('excluded_from_payroll')->default(false);
            $table->decimal('exchange_rate', 10, 4);
            $table->json('request_data')->nullable(); // لحفظ البيانات المرسلة
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('refunded_at')->nullable();
        $table->string('refunded_by')->nullable();
        $table->string('received_by')->nullable();
        $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['month', 'employee_id']);
            $table->index('project_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('external_payroll_logs');
    }
};