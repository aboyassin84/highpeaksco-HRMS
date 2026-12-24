<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBonusesTable extends Migration
{
    public function up()
    {
        Schema::create('bonuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['percentage', 'fixed']);
            $table->decimal('overtime_rate', 4, 2)->nullable();
            $table->string('condition')->nullable(); // مثلاً: حضور كامل
            $table->decimal('overtime_hours', 4, 2)->nullable(); // ساعات العمل الإضافي
            $table->decimal('holiday_bonus_value', 4, 2)->nullable(); // قيمة مكافأة الإجازة
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bonuses');
    }
}