<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
             $table->string('phone')->nullable();
            $table->string('passport_number')->nullable();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('job_title')->nullable();
            $table->decimal('expected_salary', 12, 2)->nullable();
            $table->string('currency', 10)->default('USD'); // USD أو LYD
            // جهة القدوم (من أين جاء)
            $table->string('source')->nullable();
            // عن طريق / بمعرفة / اقتراح من
            $table->string('referred_by')->nullable();
                $table->enum('candidate_type', ['new', 'returning'])->default('new');
                $table->string('old_employee_id')->nullable()->comment('رقم الموظف القديم');

            $table->string('cv_path')->nullable(); // مسار ملف السيرة الذاتية
            $table->string('photo')->nullable();
            $table->date('expected_arrival_date')->nullable();
            $table->enum('arrival_status', ['pending', 'arrived'])->default('pending');
            $table->enum('status', ['pending', 'arrived', 'hired', 'rejected'])->default('pending');
            // pending = في انتظار الوصول, arrived = تم الوصول
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('candidates');
    }
};