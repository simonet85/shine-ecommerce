<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_number')->unique()->after('user_id');
            $table->decimal('total_amount', 12, 2)->default(0)->after('order_number');
            $table->text('shipping_address')->nullable()->after('total_amount');
            $table->text('billing_address')->nullable()->after('shipping_address');
            $table->string('payment_method')->nullable()->after('billing_address');
            $table->string('payment_status')->default('pending')->after('payment_method');
            $table->foreignId('courier_id')->nullable()->constrained()->nullOnDelete()->after('payment_status');
            $table->text('notes')->nullable()->after('courier_id');
            
            // Renommer la colonne total en total_amount si elle existe
            if (Schema::hasColumn('orders', 'total')) {
                $table->dropColumn('total');
            }
            
            // Modifier le statut pour inclure plus d'options
            $table->enum('status', ['pending', 'processing', 'shipped', 'completed', 'cancelled'])->default('pending')->change();
            
            // Supprimer paid_at car nous utilisons payment_status
            if (Schema::hasColumn('orders', 'paid_at')) {
                $table->dropColumn('paid_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['courier_id']);
            $table->dropColumn([
                'order_number',
                'total_amount',
                'shipping_address',
                'billing_address',
                'payment_method',
                'payment_status',
                'courier_id',
                'notes'
            ]);
            
            // Restaurer les colonnes originales
            $table->decimal('total', 12, 2)->default(0);
            $table->enum('status', ['pending', 'paid', 'shipped', 'canceled'])->default('pending')->change();
            $table->timestamp('paid_at')->nullable();
        });
    }
};
