<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('container_specifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('container_id')->constrained('containers')->onDelete('cascade');
            $table->string('key'); // مثل: 'تكييف_نوع', 'حمام_نوع'
            $table->string('value'); // مثل: 'سبليت', 'كامل'
            $table->text('description')->nullable(); // وصف تفصيلي
            $table->string('category')->nullable(); // فئة المواصفات
            $table->timestamps();
            
            $table->index(['container_id', 'key']);
            $table->unique(['container_id', 'key']); // لمنع تكرار نفس المفتاح
        });
    }

    public function down()
    {
        Schema::dropIfExists('container_specifications');
    }
};