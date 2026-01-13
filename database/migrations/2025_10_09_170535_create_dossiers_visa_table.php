<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('dossiers_visa', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->unique();
            $table->string('nom');
            $table->string('prenoms')->nullable();
            $table->string('contact');
            $table->string('email')->nullable();
            
            // Informations voyage
            $table->string('pays_destination');
            $table->string('pays_depart')->nullable()->default('Côte d\'Ivoire');
            $table->string('type_visa');
            $table->date('date_voyage')->nullable();
            $table->string('duree_sejour')->nullable()->default('14 jours');
            $table->string('type_hebergement')->nullable()->default('Hôtel');
            $table->string('type_voyage')->nullable()->default('Seul');
            
            // Informations client
            $table->string('statut_matrimonial')->nullable();
            $table->integer('enfant')->nullable()->default(0);
            $table->string('situation_professionnelle')->nullable();
            
            // RDV
            $table->date('rdv_ambassade')->nullable();
            $table->date('rdv_bureau_psi')->nullable();
            
            // Statut et suivi
            $table->string('statut')->nullable()->default('Nouveau');
            $table->string('agent')->nullable();
            
            // Relations
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('crm_client_id')->nullable();
            
            // Timeline
            $table->timestamp('validation_docs_at')->nullable();
            $table->timestamp('soumission_at')->nullable();
            $table->timestamp('decision_at')->nullable();
            
            $table->timestamps();
            
            // Index et clés étrangères
            $table->index('uid');
            $table->index('statut');
            $table->index('user_id');
            $table->index('crm_client_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dossiers_visa');
    }
};