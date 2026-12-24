<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_employee_emergency_contacts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            
            // العنوان في مصر
            $table->string('egypt_address')->nullable();
            $table->string('egypt_governorate')->nullable();
            $table->string('egypt_city')->nullable();
            
            // رقمين موبايل في مصر
            $table->string('phone_1', 20)->nullable();
            $table->string('phone_1_relation', 50)->nullable();
            $table->string('phone_2', 20)->nullable();
            $table->string('phone_2_relation', 50)->nullable();
            
            // جهة اتصال أساسية
            $table->string('contact_person_name')->nullable();
            $table->string('contact_person_relation', 50)->nullable();
            $table->string('contact_person_phone', 20)->nullable();
            
            // الحالة الصحية
            $table->boolean('has_chronic_diseases')->default(false);
            $table->text('chronic_diseases_details')->nullable();
            $table->boolean('has_allergies')->default(false);
            $table->text('allergies_details')->nullable();
            $table->boolean('had_previous_surgery')->default(false);
            $table->text('surgery_details')->nullable();
            $table->string('blood_type', 10)->nullable();
            $table->boolean('takes_medications')->default(false);
            $table->text('medications_details')->nullable();
            
            // ملاحظات إضافية
            $table->text('notes')->nullable();
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            
            $table->unique('employee_id'); // موظف واحد = نموذج واحد
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_emergency_contacts');
    }
};