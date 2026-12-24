<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        
        Schema::create('shift_histories', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            
            $table->foreignId('from_shift_id')->constrained('shifts');
            
            $table->foreignId('to_shift_id')->constrained('shifts');
            
            $table->date('change_date');
            
            $table->string('reason')->nullable();
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            
            // إضافة indices للتحسين الأداء
            $table->index(['employee_id', 'change_date']);
            $table->index('change_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_histories');
    }
};