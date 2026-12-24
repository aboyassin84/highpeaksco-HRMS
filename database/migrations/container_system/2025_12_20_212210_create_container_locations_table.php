<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('container_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('container_id')->constrained('containers')->onDelete('cascade');
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('location_details')->nullable(); // الموقع التفصيلي داخل المشروع
            $table->text('notes')->nullable();
            $table->string('previous_location')->nullable();
            $table->string('next_location')->nullable();
            $table->foreignId('moved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->index(['container_id', 'project_id']);
            $table->index('start_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('container_locations');
    }
};