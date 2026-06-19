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
        Schema::create('abonnements', function (Blueprint $table) {
            $table->id();
            $table->string('type_abonnement'); // Type d'abonnement (mensuel, annuel, etc.)
            $table->decimal('prix', 8, 2); // Prix de l'abonnement
            $table->string('description'); // Description de l'abonnement
            $table->string('avantages'); // Avantages associés à l'abonnement
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abonnements');
    }
};
