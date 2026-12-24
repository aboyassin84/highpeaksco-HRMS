<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custody_maintenance_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->index();
            $table->unsignedBigInteger('project_id')->index();
            $table->string('asset_type', 20);
            $table->unsignedBigInteger('asset_id');
            $table->text('problem');
            $table->string('status', 20)->default('open')->index();
            $table->text('result')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['asset_type', 'asset_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custody_maintenance_requests');
    }
};
