<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuel_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fuel_request_id');
            $table->decimal('disbursed_liters', 8, 2); // الكمية المنصرفة الفعلية
            $table->dateTime('disbursed_at');
            $table->string('disbursed_by')->nullable(); // اسم من صرف الديزل
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('fuel_request_id')->references('id')->on('fuel_requests')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_transactions');
    }
};