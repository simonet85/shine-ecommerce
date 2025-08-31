<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Supprimer l'index due_date s'il existe
            if (Schema::hasColumn('invoices', 'due_date')) {
                $table->dropIndex(['due_date']);
                $table->dropColumn('due_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Recréer la colonne et l'index si on veut revenir en arrière
            $table->date('due_date')->nullable()->after('issue_date');
            $table->index('due_date');
        });
    }
};
