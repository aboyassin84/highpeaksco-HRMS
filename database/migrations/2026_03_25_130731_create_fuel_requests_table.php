<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuel_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique(); // رقم الطلب (سريال البون)
            $table->enum('fuel_type', ['petrol', 'diesel']); // نوع الوقود
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('board_member_id')->nullable();

            // الحقول الخاصة بالبنزين
            $table->decimal('coupon_value_liters', 8, 2)->nullable(); // قيمة البون باللتر (مثلاً 33 لتر)

            // الحقول الخاصة بالديزل
            $table->decimal('requested_liters', 8, 2)->nullable(); // الكمية المطلوبة
            $table->decimal('actual_liters', 8, 2)->nullable(); // الكمية الفعلية المنصرفة

            $table->date('request_date'); // تاريخ الطلب
            $table->text('notes')->nullable();

            $table->unsignedBigInteger('created_by')->nullable(); // المستخدم الذي أنشأ الطلب
            $table->timestamps();

            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('board_member_id')->references('id')->on('board_members')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_requests');
    }
};