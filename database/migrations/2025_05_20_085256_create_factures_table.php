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
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ligne_id');
            $table->unsignedBigInteger('section_id');
            $table->unsignedBigInteger('receveur_id');
            $table->decimal('montant', 8, 2);
            $table->dateTime('date_facture');
            $table->timestamps();

        // Ajoutez les contraintes de clés étrangères
        $table->foreign('ligne_id')->references('id')->on('lignes')->onDelete('cascade');
        $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
        $table->foreign('receveur_id')->references('id')->on('receveurs')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
