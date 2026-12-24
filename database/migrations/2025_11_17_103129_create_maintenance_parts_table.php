<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('maintenance_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_id')->constrained()->onDelete('cascade');
            $table->string('part_name');
            $table->string('part_number')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->decimal('total_cost', 10, 2)->default(0);
            $table->string('supplier')->nullable();
            $table->timestamps();
            
            // فهارس لتحسين الأداء
            $table->index('part_name');
            $table->index('part_number');
        });
    }

    public function down()
    {
        Schema::dropIfExists('maintenance_parts');
    }
};