<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContainerImagesTable extends Migration
{
    public function up()
    {
        Schema::create('container_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('container_id')->constrained()->onDelete('cascade');
            $table->string('image_path');
            $table->string('thumbnail_path')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->string('type')->default('general'); // general, front, back, side, interior, exterior
            $table->string('alt_text')->nullable();
            $table->json('metadata')->nullable(); // معلومات إضافية مثل حجم الملف، الأبعاد، إلخ
            $table->timestamps();
            
            $table->index(['container_id', 'sort_order']);
            $table->index(['container_id', 'is_primary']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('container_images');
    }
}