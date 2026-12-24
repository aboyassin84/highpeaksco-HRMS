<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('monthly_payroll_exclusions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->string('payroll_month'); // مثال: "2025-04"
            $table->string('reason')->nullable(); // سبب اختياري
            $table->timestamps();

            // منع استثناء نفس الموظف لنفس الشهر مرتين
            $table->unique(['employee_id', 'payroll_month']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('monthly_payroll_exclusions');
    }
};