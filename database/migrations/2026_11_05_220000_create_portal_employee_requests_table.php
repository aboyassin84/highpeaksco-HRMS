<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_employee_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('project_id')->nullable();
            $table->string('category', 32);
            $table->string('leave_type', 32)->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->time('request_time')->nullable();
            $table->text('reason');
            $table->string('status', 20)->default('pending');
            $table->text('decision_note')->nullable();
            $table->unsignedBigInteger('decided_by')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'project_id'], 'per_status_project_idx');
            $table->index('employee_id', 'per_employee_idx');
            $table->index('start_date', 'per_start_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_employee_requests');
    }
};
