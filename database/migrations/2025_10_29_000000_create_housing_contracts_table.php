<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('housing_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('monthly_rent', 12, 2); // تغيير من annual_rent إلى monthly_rent
            $table->decimal('total_value', 12, 2); // إضافة حقل جديد للقيمة الإجمالية
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('housing_contracts');
    }
};