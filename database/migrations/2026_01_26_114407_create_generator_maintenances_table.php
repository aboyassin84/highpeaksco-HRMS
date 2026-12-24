<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('generator_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('generator_id')->constrained()->onDelete('cascade');
            $table->date('maintenance_date');
            $table->date('next_maintenance_date')->nullable();
            $table->string('maintenance_type');
            $table->decimal('cost', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->string('technician_name')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('generator_maintenances');
    }
};