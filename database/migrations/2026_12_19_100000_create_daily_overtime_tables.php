<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_overtime_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->date('work_date');
            $table->enum('overtime_type', ['regular', 'special']);
            $table->decimal('hours', 8, 2);
            $table->decimal('rate_multiplier', 4, 2)->default(1.00);
            $table->string('approval_document');
            $table->enum('status', ['pending', 'approved', 'applied', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();

            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancel_reason')->nullable();

            $table->foreignId('applied_bonus_id')->nullable()->constrained('employee_bonuses')->nullOnDelete();
            $table->timestamp('applied_at')->nullable();
            $table->foreignId('applied_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('applied_base_salary', 12, 2)->nullable();
            $table->decimal('applied_daily_rate', 12, 4)->nullable();
            $table->decimal('applied_hourly_rate', 12, 4)->nullable();
            $table->decimal('applied_amount', 12, 2)->nullable();
            $table->string('applied_currency', 8)->nullable();

            $table->timestamps();

            $table->index(['project_id', 'work_date']);
            $table->index(['employee_id', 'work_date']);
            $table->index(['project_id', 'status']);
        });

        Schema::create('daily_overtime_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_overtime_record_id')->nullable()->constrained('daily_overtime_records')->nullOnDelete();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
            $table->date('work_date')->nullable();
            $table->string('action', 64);
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->json('before_data')->nullable();
            $table->json('after_data')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'work_date']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_overtime_audits');
        Schema::dropIfExists('daily_overtime_records');
    }
};
