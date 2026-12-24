<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('default_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('content_categories')->onDelete('cascade');
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('default_specifications')->nullable(); // المواصفات الافتراضية
            $table->decimal('average_value', 10, 2)->nullable(); // متوسط القيمة
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
            
            $table->index(['category_id', 'is_active']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('default_items');
    }
};