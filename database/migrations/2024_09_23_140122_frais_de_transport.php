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
        Schema::create('frais_de_transport', callback: function (Blueprint $table) {
            $table->bigIncrements(column: 'id');
            $table->string(column: 'code');

            $table->string('libllé');
            $table->timestamps(); // Ajout des colonnes created_at et updated_at (optionnel)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frais_de_transport');
    }
};
