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
    Schema::create('paiements', function (Blueprint $table) {
        $table->id();
        
        // Clés étrangères vers les tables liées
        $table->unsignedBigInteger('souscription_id');
        $table->unsignedBigInteger('ligne_id');
        
        // Attributs spécifiques à la relation paiement
        $table->decimal('montant_paye', 8, 2);
        $table->date('date_paiement');
        $table->string('mode_paiement'); // cash, carte, mobile, etc.
        $table->string('reference_transaction')->nullable();
        $table->string('statut_paiement'); // pending, completed, failed
        
        $table->timestamps();
        
        // Définition des contraintes de clés étrangères
        $table->foreign('souscription_id')
              ->references('id')->on('souscriptions')
              ->onDelete('cascade');
              
        $table->foreign('ligne_id')
              ->references('id')->on('lignes')
              ->onDelete('cascade');
        
        // Index pour améliorer les performances
        $table->index(['souscription_id', 'ligne_id']);
        
        // Optionnel : contrainte d'unicité si un paiement unique par souscription/ligne
        // $table->unique(['souscription_id', 'ligne_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
