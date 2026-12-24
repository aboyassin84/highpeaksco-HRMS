<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePenaltiesTable extends Migration
{
    public function up()
    {
        Schema::create('penalties', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم قاعدة الجزاء
            $table->enum('rule_type', ['single_late', 'cumulative_late'])->default('single_late'); // نوع القاعدة: تأخير فردي أو تراكمي
            $table->enum('type', ['percentage', 'fixed', 'day_deduction']); // نوع الجزاء: نسبة، مبلغ ثابت، خصم يوم
            $table->decimal('value', 10, 2); // القيمة (نسبة، مبلغ، أو عدد الأيام)
            $table->integer('late_threshold')->nullable(); // الحد الأدنى للتأخير (دقائق)
            $table->integer('late_count')->nullable(); // عدد التأخيرات للجزاءات التراكمية
            $table->text('description')->nullable(); // وصف اختياري
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('penalties');
    }
}