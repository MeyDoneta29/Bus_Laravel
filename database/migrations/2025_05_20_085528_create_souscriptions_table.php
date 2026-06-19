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
    Schema::create('souscriptions', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('client_id');
        $table->unsignedBigInteger('abonnement_id');
        $table->date('date_debut');
        $table->date('date_fin');
        $table->string('etat');
        $table->date('date_annulation')->nullable(); // au cas où ce n’est pas toujours rempli
        $table->timestamps();

        // Clés étrangères
        $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
        $table->foreign('abonnement_id')->references('id')->on('abonnements')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('souscriptions');
    }
};
