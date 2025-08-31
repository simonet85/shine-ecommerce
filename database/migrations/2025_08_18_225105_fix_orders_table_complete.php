<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // D'abord, mettre à jour les données existantes pour éviter les conflits
        DB::table('orders')->where('status', 'paid')->update(['status' => 'processing']);
        DB::table('orders')->where('status', 'canceled')->update(['status' => 'cancelled']);
        
        Schema::table('orders', function (Blueprint $table) {
            // Renommer la colonne 'total' en 'total_amount' si elle existe
            if (Schema::hasColumn('orders', 'total')) {
                $table->renameColumn('total', 'total_amount');
            }
            
            // Ajouter les nouvelles colonnes seulement si elles n'existent pas
            if (!Schema::hasColumn('orders', 'order_number')) {
                $table->string('order_number')->unique()->after('user_id');
            }
            if (!Schema::hasColumn('orders', 'shipping_address')) {
                $table->text('shipping_address')->nullable()->after('total_amount');
            }
            if (!Schema::hasColumn('orders', 'billing_address')) {
                $table->text('billing_address')->nullable()->after('shipping_address');
            }
            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('billing_address');
            }
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending')->after('payment_method');
            }
            if (!Schema::hasColumn('orders', 'courier_id')) {
                $table->foreignId('courier_id')->nullable()->constrained()->after('payment_status');
            }
            if (!Schema::hasColumn('orders', 'notes')) {
                $table->text('notes')->nullable()->after('courier_id');
            }
            
            // Supprimer la colonne paid_at si elle existe
            if (Schema::hasColumn('orders', 'paid_at')) {
                $table->dropColumn('paid_at');
            }
        });
        
        // Supprimer et recréer la colonne status pour éviter les problèmes d'enum
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending')->after('total_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Restaurer la structure originale
            $table->renameColumn('total_amount', 'total');
            $table->dropColumn([
                'order_number',
                'shipping_address',
                'billing_address',
                'payment_method',
                'payment_status',
                'courier_id',
                'notes'
            ]);
            $table->enum('status', ['pending', 'paid', 'shipped', 'canceled'])->default('pending')->change();
            $table->timestamp('paid_at')->nullable();
        });
    }
};
