<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('rows', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bande_id');
            $table->integer('souch')->nullable(); // ou autre type selon le besoin
            $table->integer('version')->nullable(); // ou autre type selon le besoin

            $table->string('type')->default('default_type'); // Valeur par défaut
            $table->float('consommation');
            $table->integer('effectif')->default(0); // Valeur par défaut pour effectif
            $table->float('quantite')->nullable();
            $table->string('date_debut');
            $table->string('date_fin');
            $table->timestamps();

            $table->foreign('bande_id')->references('id')->on('bandes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rows');
    }
};
