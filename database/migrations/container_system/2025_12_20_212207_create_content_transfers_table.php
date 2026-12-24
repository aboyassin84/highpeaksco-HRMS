<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('content_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('container_contents')->onDelete('cascade');
            $table->foreignId('from_container')->constrained('containers')->onDelete('cascade');
            $table->foreignId('to_container')->constrained('containers')->onDelete('cascade');
            $table->date('transfer_date');
            $table->foreignId('transferred_by')->constrained('users')->onDelete('cascade');
            $table->text('notes')->nullable();
            $table->string('transfer_reason')->nullable(); // سبب النقل
            $table->timestamps();
            
            $table->index(['item_id', 'transfer_date']);
            $table->index(['from_container', 'to_container']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('content_transfers');
    }
};