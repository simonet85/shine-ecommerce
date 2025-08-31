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
        Schema::table('invoices', function (Blueprint $table) {
            // Supprimer d'abord l'index qui contient due_date
            $table->dropIndex(['issue_date', 'due_date']);
            // Puis supprimer la colonne
            $table->dropColumn('due_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Recréer la colonne
            $table->date('due_date')->nullable()->after('issue_date');
            // Recréer l'index
            $table->index(['issue_date', 'due_date']);
        });
    }
};
