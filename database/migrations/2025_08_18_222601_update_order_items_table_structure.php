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
        Schema::table('order_items', function (Blueprint $table) {
            // Renommer 'qty' en 'quantity' seulement si la colonne existe
            if (Schema::hasColumn('order_items', 'qty')) {
                $table->renameColumn('qty', 'quantity');
            }
            
            // Renommer 'unit_price' en 'price' seulement si la colonne existe
            if (Schema::hasColumn('order_items', 'unit_price')) {
                $table->renameColumn('unit_price', 'price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Restaurer les noms originaux
            $table->renameColumn('quantity', 'qty');
            $table->renameColumn('price', 'unit_price');
        });
    }
};
