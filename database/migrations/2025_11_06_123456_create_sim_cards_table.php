<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sim_cards', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique(); // رقم الشريحة
            $table->string('company'); // اسم الشركة (ليبيانا، المدار، إلخ)
            
            // علاقة مع الموظفين (يمكن أن تكون null)
            $table->foreignId('employee_id')->nullable()->constrained()->onDelete('set null');
            
            // علاقة مع أعضاء مجلس الإدارة (يمكن أن تكون null)
            $table->foreignId('board_member_id')->nullable()->constrained()->onDelete('set null');
            
            $table->date('assignment_date')->nullable(); // تاريخ التعيين
            $table->date('return_date')->nullable(); // تاريخ التسليم
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sim_cards');
    }
};