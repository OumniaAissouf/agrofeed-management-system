<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Vehicules extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicules', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique(); // Matricule unique pour chaque véhicule
            $table->string('proprietaire');        // Propriétaire du véhicule
            $table->integer('tare')->default(0);   // Tare du véhicule
            $table->integer('capacite')->default(0); // Capacité du véhicule
            $table->string('chauffeur');           // Nom du chauffeur associé
            $table->timestamps();                  // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vehicules');
    }
}

