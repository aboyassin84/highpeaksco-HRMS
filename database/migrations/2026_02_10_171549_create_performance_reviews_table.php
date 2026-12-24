<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('reviewer_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->integer('rating')->comment('1-7: 7=ممتاز, 1=ضعيف جدا');
            $table->text('comments')->nullable();
            $table->string('review_period')->comment('مثال: يناير 2024');
            $table->timestamps();
            
            $table->unique(['employee_id', 'reviewer_id', 'review_period'], 'unique_review');
        });
    }

    public function down()
    {
        Schema::dropIfExists('performance_reviews');
    }
};