<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'paid_at')) {
                $table->dateTime('paid_at')->nullable()->after('issue_date');
            }
            if (!Schema::hasColumn('invoices', 'cancelled_at')) {
                $table->dateTime('cancelled_at')->nullable()->after('paid_at');
            }
            if (!Schema::hasColumn('invoices', 'shipped_at')) {
                $table->dateTime('shipped_at')->nullable()->after('cancelled_at');
            }
            if (!Schema::hasColumn('invoices', 'delivered_at')) {
                $table->dateTime('delivered_at')->nullable()->after('shipped_at');
            }
            if (!Schema::hasColumn('invoices', 'refunded_at')) {
                $table->dateTime('refunded_at')->nullable()->after('delivered_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'refunded_at')) {
                $table->dropColumn('refunded_at');
            }
            if (Schema::hasColumn('invoices', 'delivered_at')) {
                $table->dropColumn('delivered_at');
            }
            if (Schema::hasColumn('invoices', 'shipped_at')) {
                $table->dropColumn('shipped_at');
            }
            if (Schema::hasColumn('invoices', 'cancelled_at')) {
                $table->dropColumn('cancelled_at');
            }
            if (Schema::hasColumn('invoices', 'paid_at')) {
                $table->dropColumn('paid_at');
            }
        });
    }
};
