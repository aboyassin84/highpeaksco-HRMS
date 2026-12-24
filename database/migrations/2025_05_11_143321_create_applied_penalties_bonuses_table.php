<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppliedPenaltiesBonusesTable extends Migration
{
    public function up(): void
    {
        Schema::create('applied_penalties_bonuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('penalty_id')->nullable();
            $table->unsignedBigInteger('bonus_id')->nullable();
            $table->decimal('amount', 8, 2); // القيمة (موجب للمكافأة، سالب للجزاء)
            $table->date('applied_date'); // تاريخ التطبيق
            $table->string('description'); // وصف
            $table->timestamps();

            // العلاقات (foreign keys)
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('penalty_id')->references('id')->on('penalties')->onDelete('set null');
            $table->foreign('bonus_id')->references('id')->on('bonuses')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applied_penalties_bonuses');
    }
}