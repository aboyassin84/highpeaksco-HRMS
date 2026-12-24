<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('fingerprint_sync_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->timestamp('event_timestamp')->nullable();
            $table->enum('action', ['check_in', 'check_out']);
            $table->string('device_ip')->nullable();
            $table->boolean('processed')->default(false);
            $table->timestamp('processed_at')->nullable();
            $table->text('error_message')->nullable();
            $table->json('raw_data')->nullable();
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            
            // ✅ إندكسات للسرعة
            $table->index(['processed', 'created_at']);
            $table->index(['employee_id', 'event_timestamp']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('fingerprint_sync_events');
    }
};