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
    Schema::create('mouvements', function (Blueprint $table) {
        $table->id();
        $table->string('code');
        $table->string('type_mouvement');
        $table->enum('mouvement_type', ['recette', 'depense']);
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('mouvements');
}
};
