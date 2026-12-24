<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if ($this->hasIndex('job_applications_national_id_unique')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->dropUnique('job_applications_national_id_unique');
            });
        }

        if (! Schema::hasColumn('job_applications', 'national_id_active')) {
            DB::statement("
                ALTER TABLE job_applications
                ADD COLUMN national_id_active VARCHAR(255)
                GENERATED ALWAYS AS (IF(`deleted_at` IS NULL, `national_id`, NULL)) VIRTUAL
            ");
        }

        if (! $this->hasIndex('job_applications_national_id_active_unique')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->unique('national_id_active', 'job_applications_national_id_active_unique');
            });
        }
    }

    public function down(): void
    {
        if ($this->hasIndex('job_applications_national_id_active_unique')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->dropUnique('job_applications_national_id_active_unique');
            });
        }

        if (Schema::hasColumn('job_applications', 'national_id_active')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->dropColumn('national_id_active');
            });
        }

        if (! $this->hasIndex('job_applications_national_id_unique')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->unique('national_id');
            });
        }
    }

    private function hasIndex(string $name): bool
    {
        $database = DB::getDatabaseName();
        $row = DB::selectOne(
            'SELECT COUNT(*) AS c
             FROM information_schema.statistics
             WHERE table_schema = ? AND table_name = ? AND index_name = ?',
            [$database, 'job_applications', $name]
        );

        return (int) ($row->c ?? 0) > 0;
    }
};
