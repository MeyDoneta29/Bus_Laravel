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
    Schema::create('posséder', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('bus_id');
        $table->unsignedBigInteger('ligne_id');

        // Contraintes de clés étrangères
        $table->foreign('bus_id')->references('id')->on('buses')->onDelete('cascade');
        $table->foreign('ligne_id')->references('id')->on('lignes')->onDelete('cascade');
        
        // Index unique pour éviter les doublons (un bus ne peut être assigné qu'une fois à la même ligne)
        $table->unique(['bus_id', 'ligne_id']);
        
        // Colonnes supplémentaires spécifiques à cette relation (optionnel)
        $table->date('date_assignation')->nullable();
        $table->boolean('actif')->default(true);
        $table->string('statut')->default('en_service');
        
        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posséder');
    }
};
