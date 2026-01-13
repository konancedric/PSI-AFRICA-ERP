<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // ✅ REMPLACEZ 'dossiers_visa' par le vrai nom de votre table
        Schema::table('dossiers_visas', function (Blueprint $table) {
            // Vérifier si les colonnes n'existent pas déjà avant de les ajouter
            if (!Schema::hasColumn('dossiers_visas', 'validation_docs_at')) {
                $table->timestamp('validation_docs_at')->nullable()->after('statut');
            }
            if (!Schema::hasColumn('dossiers_visas', 'soumission_at')) {
                $table->timestamp('soumission_at')->nullable()->after('validation_docs_at');
            }
            if (!Schema::hasColumn('dossiers_visas', 'decision_at')) {
                $table->timestamp('decision_at')->nullable()->after('soumission_at');
            }
        });
    }

    public function down()
    {
        Schema::table('dossiers_visas', function (Blueprint $table) {
            $table->dropColumn(['validation_docs_at', 'soumission_at', 'decision_at']);
        });
    }
};