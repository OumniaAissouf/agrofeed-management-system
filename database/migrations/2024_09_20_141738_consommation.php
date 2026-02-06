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
        Schema::create("consommation", function (Blueprint $table) {
            $table->bigIncrements("id");
            $table->unsignedBigInteger("Souch");
            $table->unsignedBigInteger("type");
            $table->unsignedBigInteger("Version");
            $table->unsignedBigInteger("De");
            $table->unsignedBigInteger("à");
            $table->integer('consommation')->after('à'); // تضيف حقل "consommation" بعد حقل "à"

            $table->timestamps();
            $table->foreign("souch")->references("id")->on("souch");
            $table->foreign("type")->references("id")->on("types_consommation");

        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("consomation");
    }
};
