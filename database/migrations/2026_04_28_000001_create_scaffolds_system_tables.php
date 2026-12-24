<?php
// database/migrations/2024_01_01_000001_create_scaffolds_system_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
       
        // ==========================================
        // الجدول الرئيسي: السقالات والجكات
        // ==========================================
        Schema::create('scaffolds', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // كود تلقائي
            $table->enum('category', ['scaffold', 'other'])->default('scaffold'); // سقالة أو اخرى
            $table->string('name'); // الاسم (سقالة تونسية / جاكة حديد 50 سم)
            
            // أبعاد السقالة (تستخدم فقط لو category = scaffold)
            $table->decimal('length', 10, 2)->nullable(); // الطول
            $table->decimal('width', 10, 2)->nullable();  // العرض
            $table->decimal('height', 10, 2)->nullable(); // الارتفاع
            
            // وصف إضافي (للسقالة أو الجاكة)
            $table->text('description')->nullable();
            
            // الحالة
            $table->string('status')->default('جيد');
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            $table->softDeletes();
        });

        // ==========================================
        // جدول أرصدة المشاريع
        // ==========================================
        Schema::create('scaffold_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scaffold_id')->constrained()->onDelete('cascade');
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(0);
            $table->timestamps();
            
            $table->unique(['scaffold_id', 'project_id']);
        });

        // ==========================================
        // جدول سجل الحركات
        // ==========================================
        Schema::create('scaffold_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scaffold_id')->constrained()->onDelete('cascade');
            $table->foreignId('from_project_id')->nullable()->constrained('projects')->onDelete('set null');
            $table->foreignId('to_project_id')->nullable()->constrained('projects')->onDelete('set null');
            $table->enum('movement_type', ['in', 'out', 'transfer', 'adjust']);
            $table->integer('quantity');
            $table->integer('balance_before');
            $table->integer('balance_after');
            $table->text('reason')->nullable();
             $table->string('receiver_name')->nullable();
            $table->date('movement_date');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('scaffold_movements');
        Schema::dropIfExists('scaffold_balances');
        Schema::dropIfExists('scaffolds');
    }
};