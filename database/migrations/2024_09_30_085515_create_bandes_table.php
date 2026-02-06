<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBandesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bandes', function (Blueprint $table) {
            // Champ auto-incrémenté pour le numéro de bande
            $table->id(); // Correspond à num_bande

            // Clé étrangère pour les clients
            $table->unsignedBigInteger('client_id')->index();
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');

            // Clé étrangère pour les souches
            $table->unsignedBigInteger('souche_id');
            $table->foreign('souche_id')->references('id')->on('souch')->onDelete('cascade');

            // Clé étrangère pour les éleveurs
            $table->unsignedBigInteger('eleveur_id')->index();
            $table->foreign('eleveur_id')->references('id')->on('eleveurs'); // Suppression de onDelete et onUpdate
            $table->unsignedBigInteger('consommation_id')->index();
            $table->foreign('consommation_id')->references('id')->on('consommation'); // Suppression de onDelete et onUpdate

            // Autres colonnes
            $table->integer('effectif');
            $table->date('date_debut');
            $table->string(column: 'version');
            $table->date('date_fin')->nullable();
            $table->integer(column: 'quantite_bande')->nullable();
            $table->boolean('fin_bande')->default(0);

            // Timestamps
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bandes');
    }
}
