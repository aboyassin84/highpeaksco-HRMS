<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('container_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('container_id')->constrained('containers')->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('content_categories')->onDelete('set null');
            $table->foreignId('default_item_id')->nullable()->constrained('default_items')->onDelete('set null');
            $table->string('name');
            $table->integer('quantity')->default(1);
            $table->string('barcode')->unique()->nullable(); // باركود خاص بالعنصر
            $table->enum('status', ['active', 'damaged', 'lost', 'maintenance'])->default('active');
            $table->text('specifications')->nullable(); // مواصفات إضافية للعنصر
            $table->decimal('value', 10, 2)->nullable(); // القيمة المالية
            $table->date('purchase_date')->nullable(); // تاريخ الشراء
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['container_id', 'category_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('container_contents');
    }
};