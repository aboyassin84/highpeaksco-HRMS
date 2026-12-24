<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('deletion_requests', function (Blueprint $table) {
            $table->id();
            $table->morphs('requestable'); // هذا سينشئ عمودين: requestable_id و requestable_type
            $table->unsignedBigInteger('requested_by'); // المستخدم الذي طلب الحذف
            $table->text('deletion_reason')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->unsignedBigInteger('reviewed_by')->nullable(); // من قام بالمراجعة (موافقة/رفض)
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable(); // ملاحظات المراجعة (مثلاً سبب الرفض)
            $table->timestamps();

            // العلاقات (يمكن إضافتها لاحقاً في الكود)
            $table->foreign('requested_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');

            // فهرس لتحسين سرعة البحث
            $table->index(['requestable_type', 'requestable_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('deletion_requests');
    }
};