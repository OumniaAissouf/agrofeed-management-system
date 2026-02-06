<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMouvements2Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mouvements2', function (Blueprint $table) {
            $table->id(); // Ajouter une clé primaire
            $table->string('type_mouvement');
            $table->text('commentaire');
            $table->date('date');
            $table->decimal('montant', 10, 2); // Le montant avec 2 décimales
            $table->string('type');
            $table->string('numero_facture');
            $table->string('exp_sage');
            $table->timestamps(); // Pour created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mouvements2');
    }
}
