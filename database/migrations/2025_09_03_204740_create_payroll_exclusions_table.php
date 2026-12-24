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
        Schema::create('payroll_exclusions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('employee_id')->constrained()->onDelete('cascade');
    $table->date('month'); // الشهر (مثال: 2024-01-01)
    $table->text('reason'); // سبب الاستبعاد
    $table->foreignId('excluded_by')->constrained('users')->onDelete('cascade');
    $table->timestamps();
    
    $table->unique(['employee_id', 'month']); // منع تكرار الاستبعاد لنفس الموظف في نفس الشهر
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_exclusions');
    }
};
