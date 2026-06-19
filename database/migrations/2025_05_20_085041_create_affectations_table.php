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
        Schema::create('affectations', function (Blueprint $table) {
            $table->id(); 
            $table->unsignedBigInteger('bus_id');
            $table->unsignedBigInteger('chauffeur_id')->nullable();
            $table->unsignedBigInteger('receveur_id')->nullable();
            $table->unsignedBigInteger('controlleur_id')->nullable();
        // Définition des clés étrangères
            $table->foreign('bus_id')->references('id')->on('buses')->onDelete('cascade');
            $table->foreign('chauffeur_id')->references('id')->on('chauffeurs')->onDelete('cascade');
            $table->foreign('receveur_id')->references('id')->on('receveurs')->onDelete('cascade');
            $table->foreign('controlleur_id')->references('id')->on('controlleurs')->onDelete('cascade');

        // Données supplémentaires spécifiques à l'affectation
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->string('statut')->default('active');
            $table->text('remarques')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affectations');
    }
};
