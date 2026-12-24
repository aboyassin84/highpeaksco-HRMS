<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeBonusesTable extends Migration
{
    public function up()
    {
        Schema::create('employee_bonuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->enum('bonus_type', ['overtime', 'holiday', 'manual'])->default('overtime'); // نوع المكافأة
            $table->foreignId('attendance_id')->nullable()->constrained()->onDelete('cascade');
            $table->date('applied_date');
            $table->decimal('amount', 10, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employee_bonuses');
    }
}