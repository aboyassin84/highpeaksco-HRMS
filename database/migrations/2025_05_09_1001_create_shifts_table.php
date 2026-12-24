    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    class CreateShiftsTable extends Migration
    {
        public function up()
        {
            Schema::create('shifts', function (Blueprint $table) {
                $table->id();
                $table->string('name'); // اسم الشيفت (مثل صباحي، مسائي)
                $table->time('start_time'); // وقت بداية الشيفت
                $table->time('end_time'); // وقت نهاية الشيفت
                $table->decimal('hours', 5, 1);
                $table->text('description')->nullable(); // وصف اختياري
                $table->timestamps();
            });
        }

        public function down()
        {
            Schema::dropIfExists('shifts');
        }
    }