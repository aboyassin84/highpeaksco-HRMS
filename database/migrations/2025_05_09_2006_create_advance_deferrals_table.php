<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('advance_deferrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('advance_id')->constrained('advances')->onDelete('cascade');
            $table->date('deferred_month')->index(); // YYYY-MM-01 format
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('advance_deferrals');
    }
};