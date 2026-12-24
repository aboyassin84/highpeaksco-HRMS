<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('vehicle_assignments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
        $table->foreignId('employee_id')->nullable()->constrained()->onDelete('cascade');
        $table->foreignId('board_member_id')->nullable()->constrained('board_members')->onDelete('cascade');
        $table->date('assigned_date');
        $table->date('return_date')->nullable();
        $table->foreignId('assigned_by')->constrained('users')->onDelete('restrict');
        $table->text('purpose')->nullable();
        $table->text('notes')->nullable();
        $table->date('expected_return_date')->nullable();
        $table->timestamps();

        // فهارس
        $table->index(['vehicle_id', 'employee_id']);
        $table->index(['vehicle_id', 'board_member_id']);
        $table->index('assigned_date');
        $table->index('return_date');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('vehicle_assignments');
    }
};