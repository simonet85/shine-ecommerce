<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'shipping_address')) {
                $table->text('shipping_address')->nullable()->after('customer_country');
            }
            if (!Schema::hasColumn('invoices', 'shipping_country')) {
                $table->string('shipping_country')->nullable()->after('shipping_address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'shipping_country')) {
                $table->dropColumn('shipping_country');
            }
            if (Schema::hasColumn('invoices', 'shipping_address')) {
                $table->dropColumn('shipping_address');
            }
        });
    }
};
