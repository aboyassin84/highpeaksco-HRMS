<?php
// database/migrations/2026_05_23_000001_create_assembly_boms_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('assembly_boms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_scaffold_id')->constrained('scaffolds')->onDelete('cascade')->comment('الصنف الأب (المركب)');
            $table->foreignId('component_scaffold_id')->constrained('scaffolds')->onDelete('cascade')->comment('المكون');
            $table->integer('quantity')->default(1)->comment('عدد المكونات المطلوبة');
            $table->timestamps();
            
            // منع تكرار نفس المكون في نفس الصنف الأب
            $table->unique(['parent_scaffold_id', 'component_scaffold_id'], 'unique_parent_component');
        });
    }

    public function down()
    {
        Schema::dropIfExists('assembly_boms');
    }
};