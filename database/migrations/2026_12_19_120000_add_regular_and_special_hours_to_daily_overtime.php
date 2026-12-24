<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daily_overtime_records', function (Blueprint $table) {
            if (!Schema::hasColumn('daily_overtime_records', 'regular_hours')) {
                $table->decimal('regular_hours', 8, 2)->default(0)->after('work_date');
            }
            if (!Schema::hasColumn('daily_overtime_records', 'special_hours')) {
                $table->decimal('special_hours', 8, 2)->default(0)->after('regular_hours');
            }
        });

        DB::statement("ALTER TABLE daily_overtime_records MODIFY overtime_type ENUM('regular','special','both') NOT NULL DEFAULT 'regular'");

        DB::table('daily_overtime_records')->orderBy('id')->chunkById(100, function ($rows) {
            foreach ($rows as $row) {
                $regular = 0;
                $special = 0;
                if (($row->overtime_type ?? '') === 'special') {
                    $special = (float) $row->hours;
                } else {
                    $regular = (float) $row->hours;
                }
                DB::table('daily_overtime_records')->where('id', $row->id)->update([
                    'regular_hours' => $regular,
                    'special_hours' => $special,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('daily_overtime_records', function (Blueprint $table) {
            if (Schema::hasColumn('daily_overtime_records', 'regular_hours')) {
                $table->dropColumn('regular_hours');
            }
            if (Schema::hasColumn('daily_overtime_records', 'special_hours')) {
                $table->dropColumn('special_hours');
            }
        });
    }
};
