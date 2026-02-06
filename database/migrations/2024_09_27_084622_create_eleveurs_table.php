<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEleveursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('eleveurs', function (Blueprint $table) {
            $table->id();

            // Relation avec la table clients
            $table->unsignedBigInteger('client_id');
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
            $table->foreign('type_transport')->references('id')->on('frais_de_transport')->onDelete('cascade');

            // Code client (code éleveur)
            $table->string('code_eleveur')->nullable();
            $table->string('ferme');
            $table->string('adresse');
            $table->string('KILOM');

            $table->integer('tel');
            $table->integer('fax');
            $table->string('code_postal');  // Input pour code postal
            $table->string('commune');      // Input pour la commune
            $table->boolean('gestion_stock')->default(false);  // Input de sélection
            $table->boolean('gestion_bandes')->default(false);  // Input de sélection pour la facturation
            $table->unsignedBigInteger('type_transport');  // Sélection du type de transport (extrait de la table frais livraison)
            $table->enum('mode_livraison', ['livraison', 'expedition']);  // Radio buttons pour mode de livraison
            $table->boolean('modifiable_dans_le_bascule')->default(false);  // Input de sélection
            $table->boolean('facturation')->default(false);  // Input de sélection pour la facturation
            $table->boolean('forfait')->default(false);  // Sélection pour le forfait (oui/non)
            $table->string('duree_forfait')->nullable();  // Input pour la durée du forfait, peut être vide si forfait = false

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
        Schema::dropIfExists('eleveurs');
    }
}
