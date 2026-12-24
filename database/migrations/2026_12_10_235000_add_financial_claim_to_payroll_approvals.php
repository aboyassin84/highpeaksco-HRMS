<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('payroll_approvals', function (Blueprint $table) {
            if (! Schema::hasColumn('payroll_approvals', 'financial_claim_at')) {
                $table->timestamp('financial_claim_at')->nullable()->after('notes');
            }
            if (! Schema::hasColumn('payroll_approvals', 'financial_claim_by')) {
                $table->unsignedBigInteger('financial_claim_by')->nullable()->after('financial_claim_at');
            }
        });
    }

    public function down()
    {
        Schema::table('payroll_approvals', function (Blueprint $table) {
            if (Schema::hasColumn('payroll_approvals', 'financial_claim_by')) {
                $table->dropColumn('financial_claim_by');
            }
            if (Schema::hasColumn('payroll_approvals', 'financial_claim_at')) {
                $table->dropColumn('financial_claim_at');
            }
        });
    }
};
