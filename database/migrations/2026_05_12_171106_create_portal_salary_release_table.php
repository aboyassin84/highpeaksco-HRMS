<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_salary_release', function (Blueprint $table) {
            $table->id();
            $table->integer('project_id');
            $table->date('month');
            $table->boolean('is_visible')->default(false);
            $table->integer('created_by')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['project_id', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_salary_release');
    }
};