<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('meal_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('currency', 10);  // USD, LYD, EUR, إلخ
            $table->decimal('meal_amount', 10, 2);  // قيمة بدل الوجبة
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['project_id', 'currency']); // منع تكرار نفس المشروع+العملة
        });
    }

    public function down()
    {
        Schema::dropIfExists('meal_settings');
    }
};