<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('daily_workers_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->date('work_date');
            $table->integer('worker_count');
            $table->decimal('daily_wage', 10, 2);
            $table->text('work_description');
            $table->decimal('total_amount', 10, 2);
            $table->boolean('show_in_payroll')->default(true);
            $table->timestamps();
            
            $table->index('work_date');
            $table->index(['project_id', 'work_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('daily_workers_logs');
    }
};