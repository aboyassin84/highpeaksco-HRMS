<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('allowances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->string('type');
            $table->decimal('amount', 10, 2);
            $table->boolean('is_insurable')->default(false); // العمود الجديد: هل العلاوة خاضعة للتأمينات؟
            $table->date('date');
                        $table->date('end_date')->nullable()->comment('تاريخ إيقاف العلاوة - null يعني مستمرة');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('allowances');
    }
};