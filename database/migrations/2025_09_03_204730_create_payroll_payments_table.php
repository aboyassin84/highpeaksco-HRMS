<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payroll_payments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('employee_id')->constrained()->onDelete('cascade');
    $table->date('month'); // الشهر (مثال: 2024-01-01)
    $table->foreignId('paid_by')->constrained('users')->onDelete('cascade');
    $table->timestamp('paid_at');
    $table->decimal('paid_amount', 10, 2)->nullable();
    $table->decimal('paid_amount_lyd', 10, 2)->nullable();
    $table->decimal('exchange_rate', 8, 2)->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
    
    $table->unique(['employee_id', 'month']); // منع تكرار الصرف لنفس الموظف في نفس الشهر
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_payments');
    }
};
