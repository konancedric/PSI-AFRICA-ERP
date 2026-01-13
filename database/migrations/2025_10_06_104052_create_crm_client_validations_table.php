<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCrmClientValidationsTable extends Migration
{
    public function up()
    {
        Schema::create('crm_client_validations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('crm_clients')->onDelete('cascade');
            $table->string('pays_destination');
            $table->string('pays_depart');
            $table->string('type_visa');
            $table->string('duree_sejour');
            $table->date('date_voyage');
            $table->string('type_hebergement');
            $table->string('statut_matrimonial');
            $table->boolean('enfant')->default(false);
            $table->string('situation_professionnelle');
            $table->dateTime('rdv_ambassade');
            $table->dateTime('rdv_bureau_psi');
            $table->string('type_voyage');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('crm_client_validations');
    }
}