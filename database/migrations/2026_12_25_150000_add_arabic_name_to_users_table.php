<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'arabic_name')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('arabic_name')->nullable()->after('name');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('users', 'arabic_name')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('arabic_name');
        });
    }
};
