<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            $table->foreignId('project_id')
                ->nullable()
                ->constrained('projects')
                ->nullOnDelete();

            $table->enum('memo_type', [
                'salary_increase',
                'deduction',
                'termination',
                'bonus',
                'leave',
                'transfer',
            ]);

            $table->string('title');

            // جميع بيانات النموذج مخزنة كـ JSON
            $table->json('data');
            $table->text('memo_notes')->nullable();
            $table->enum('status', [
                'draft',
                'pending',
                'approved',
                'rejected',
                'completed',
            ])->default('pending');

            $table->foreignId('created_by');

            $table->foreignId('approved_by')
                ->nullable();

            $table->timestamp('approved_at')
                ->nullable();

            $table->text('notes')
                ->nullable();

            $table->timestamps();

            $table->index('memo_type');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memos');
    }
};