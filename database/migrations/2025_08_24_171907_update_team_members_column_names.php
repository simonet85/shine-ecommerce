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
        Schema::table('team_members', function (Blueprint $table) {
            // Renommer job_title en position
            $table->renameColumn('job_title', 'position');
            
            // Renommer active en is_active
            $table->renameColumn('active', 'is_active');
            
            // Ajouter les colonnes manquantes
            $table->string('twitter')->nullable()->after('linkedin');
            $table->string('instagram')->nullable()->after('twitter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            // Renommer position en job_title
            $table->renameColumn('position', 'job_title');
            
            // Renommer is_active en active
            $table->renameColumn('is_active', 'active');
            
            // Supprimer les colonnes ajoutées
            $table->dropColumn(['twitter', 'instagram']);
        });
    }
};
