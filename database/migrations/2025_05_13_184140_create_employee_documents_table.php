<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeDocumentsTable extends Migration
{
    public function up()
    {
        Schema::create('employee_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade'); // ربط الموظف
            $table->string('file_name');    // اسم الملف (اختياري لو عايز تعرضه)
            $table->string('file_path');    // مسار الملف الفعلي
            $table->string('type')->nullable(); // نوع المستند (هوية - شهادة - إلخ)
            $table->text('description')->nullable(); // وصف إضافي إن حبيت
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employee_documents');
    }
}