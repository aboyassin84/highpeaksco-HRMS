<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->string('month', 7); // YYYY-MM format, e.g., 2025-05
            $table->decimal('base_salary', 10, 2);
            $table->decimal('net_salary', 10, 2);
            $table->decimal('total_penalties', 10, 2)->default(0);
            $table->decimal('total_bonuses', 10, 2)->default(0);
            $table->decimal('total_allowances', 10, 2)->default(0);
            $table->decimal('total_advances', 10, 2)->default(0);
            $table->enum('currency', ['LYD', 'USD'])->default('LYD');
            $table->foreignId('project_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->enum('calculation_type', ['fixed', 'daily'])->default('fixed');
            $table->integer('working_days')->default(0);
            $table->integer('absence_days')->default(0);
            $table->string('transaction_id')->nullable(); // For accounting export
            $table->enum('status', ['pending', 'finalized'])->default('pending');
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable(); // References users.id
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexes for performance
            $table->index(['employee_id', 'month']);
            $table->index('status');
            $table->index('project_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};