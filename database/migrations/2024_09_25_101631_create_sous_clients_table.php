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
        Schema::create('sous_clients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('nom_client'); // CT_Num devient code_client
            $table->string('sous_client'); // CT_Intitule devient nom_client
            $table->timestamps();
            $table->foreign('nom_client')->references(columns: 'id')->on('clients');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sous_clients');
    }
};
