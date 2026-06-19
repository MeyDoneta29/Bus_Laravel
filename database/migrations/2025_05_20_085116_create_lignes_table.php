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
        Schema::create('lignes', function (Blueprint $table) {
            $table->id();
            $table->string('nom_ligne');
            $table->string('point_depart');
            $table->string('point_arrivee');
            $table->decimal('distance_km', 8, 2);
            $table->timestamps();
        });

        // Modifier la table 'buses' pour ajouter la clé étrangère 'ligne_id'
        Schema::table('buses', function (Blueprint $table) {
            $table->unsignedBigInteger('ligne_id')->nullable()->after('id');
            $table->foreign('ligne_id')->references('id')->on('lignes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Il faut d'abord supprimer la clé étrangère de la table 'buses'
        Schema::table('buses', function (Blueprint $table) {
            $table->dropForeign(['ligne_id']);
            $table->dropColumn('ligne_id');
        });

        Schema::dropIfExists('lignes');
    }
};
