<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveRequestsTable extends Migration
{
    public function up()
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')->constrained()->onDelete('cascade');

            $table->enum('type', ['annual', 'sick', 'official', 'other']);

            $table->date('start_date');
            $table->date('end_date');

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');

            $table->text('reason')->nullable();

            // 🔥 نسبة الخصم من الراتب
            $table->decimal('deduction_percentage', 5, 2)->nullable()->comment('نسبة الخصم من الراتب (0-100)');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('leave_requests');
    }
}
