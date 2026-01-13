<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateErpClientsTable extends Migration
{
    public function up()
    {
        Schema::create('erp_clients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('crm_client_id')->unique();
            $table->json('data');
            $table->timestamp('updated_at');
            
            $table->foreign('crm_client_id')->references('id')->on('crm_clients')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('erp_clients');
    }
}