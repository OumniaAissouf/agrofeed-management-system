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
        Schema::table('vehicules', function (Blueprint $table) {

            // Ajout de la nouvelle colonne avec une relation de clé étrangère
            $table->unsignedBigInteger('chauffeur_id'); // Nouvelle colonne pour la clé étrangère
            $table->foreign('chauffeur_id')
                  ->references('id')
                  ->on('transporteurs')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       //
    }
};
