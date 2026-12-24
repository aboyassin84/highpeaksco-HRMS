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
        Schema::create('employment_interruptions', function (Blueprint $table) {
            $table->id();

            // رقم الموظف
            $table->foreignId('employee_id')
                  ->constrained('employees')
                  ->cascadeOnDelete();

            // تاريخ بداية الانقطاع
            $table->date('break_start_date');

            // تاريخ نهاية الانقطاع (قد يكون مفتوح)
            $table->date('break_end_date')->nullable();

            // سبب الانقطاع
            $table->string('break_reason')->nullable();

            // ملاحظات
            $table->text('notes')->nullable();

            // timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employment_interruptions');
    }
};
