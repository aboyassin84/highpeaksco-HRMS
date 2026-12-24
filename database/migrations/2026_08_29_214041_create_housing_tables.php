<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // =============================================
        // جدول 1: السكن الرئيسي
        // =============================================
        Schema::create('housing', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->integer('total_apartments')->default(0);
            $table->text('details')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // =============================================
        // جدول 2: الشقق
        // =============================================
        Schema::create('housing_apartments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('housing_id')->constrained('housing')->onDelete('cascade');
            $table->string('name');
            $table->integer('total_rooms')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // =============================================
        // جدول 3: الغرف
        // =============================================
        Schema::create('housing_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apartment_id')->constrained('housing_apartments')->onDelete('cascade');
            $table->integer('room_number');
            $table->integer('capacity')->default(4);
            $table->integer('current_occupancy')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // =============================================
        // جدول 4: سكن الموظفين
        // =============================================
        Schema::create('employee_housing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('room_id')->constrained('housing_rooms')->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->date('assigned_date')->nullable();
            $table->date('move_out_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // منع تسجيل نفس الموظف في أكثر من غرفة نشطة
            $table->unique(['employee_id', 'is_active']);
        });

        // =============================================
        // جدول 5: سجل النقلات
        // =============================================
        Schema::create('housing_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('from_room_id')->nullable()->constrained('housing_rooms')->onDelete('set null');
            $table->foreignId('to_room_id')->nullable()->constrained('housing_rooms')->onDelete('set null');
            $table->foreignId('from_housing_id')->nullable()->constrained('housing')->onDelete('set null');
            $table->foreignId('to_housing_id')->nullable()->constrained('housing')->onDelete('set null');
            $table->date('transfer_date');
            $table->string('transfer_type')->default('internal');
            $table->text('reason')->nullable();
            $table->foreignId('transferred_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housing_transfers');
        Schema::dropIfExists('employee_housing');
        Schema::dropIfExists('housing_rooms');
        Schema::dropIfExists('housing_apartments');
        Schema::dropIfExists('housing');
    }
};