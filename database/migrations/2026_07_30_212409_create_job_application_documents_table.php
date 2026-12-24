<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_application_documents', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('job_application_id')
                  ->constrained('job_applications')
                  ->onDelete('cascade');
            
            $table->string('file_name');
            $table->string('file_path');
            
            $table->enum('document_type', [
                'application_form',
                'id_copy',
                'photo',
                'certificate',
                'experience',
                'contract',
                'other'
            ])->default('other');
            
            $table->string('description')->nullable();
            $table->boolean('is_signed')->default(false);
            $table->boolean('is_signed_by_manager')->default(false); // ✅ توقيع مدير المشروع
            
            $table->timestamps();
            
            $table->index('job_application_id');
            $table->index('document_type');
            $table->index('is_signed_by_manager');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_application_documents');
    }
};