<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('phone', 20)->nullable()->unique();
            $table->foreignId('department_id')->constrained()->onDelete('restrict');
            $table->foreignId('shift_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('project_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('employee_type', ['normal', 'vip', 'excluded'])->default('normal');
            $table->enum('work_status', ['regular', 'casual'])->default('regular');
            $table->string('job_number', 50)->nullable();
            $table->string('certificate')->nullable();
            $table->decimal('base_salary', 10, 2);
            $table->enum('currency', ['LYD', 'USD'])->default('LYD');
            $table->date('hire_date');
            $table->string('photo')->nullable();
            $table->text('address')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('id_number', 50)->nullable()->unique();
            $table->boolean('is_active')->default(true);
            $table->date('birth_date')->nullable();
            $table->string('job_title')->nullable();
            $table->enum('insured', ['yes', 'no'])->default('no');
            $table->decimal('insurance_value', 10, 2)->nullable();
            $table->enum('insurance_type', ['percentage', 'fixed'])->nullable()->default('percentage');
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable();
            $table->date('census_card_issue_date')->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_account_number', 50)->nullable();
            $table->string('nationality', 100)->nullable();
            $table->integer('annual_leaves')->nullable()->default(0);
            $table->boolean('has_contract')->default(false);
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->boolean('has_meal')->default(false); // أو ->default(0)
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');


            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};