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
        Schema::table('notifications', function (Blueprint $table) {
            // Modifier l'enum type pour inclure tous les types nécessaires
            $table->enum('type', ['info', 'success', 'warning', 'error', 'promotion', 'product', 'system', 'stock'])->default('info')->change();
            
            // Modifier l'enum target_audience pour inclure 'admin' au singulier
            $table->enum('target_audience', ['all', 'customers', 'admins', 'admin'])->default('all')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            // Restaurer les enums originaux
            $table->enum('type', ['info', 'success', 'warning', 'error'])->default('info')->change();
            $table->enum('target_audience', ['all', 'customers', 'admins'])->default('all')->change();
        });
    }
};
