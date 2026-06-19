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
        Schema::table('admins', function (Blueprint $table) {
            $table->date('date_embauche')->nullable()->after('departement');
        });

        Schema::table('chauffeurs', function (Blueprint $table) {
            $table->date('date_embauche')->nullable()->after('date_expiration_permis');
            $table->string('numero_permis')->nullable()->change();
            $table->date('date_expiration_permis')->nullable()->change();
        });

        Schema::table('receveurs', function (Blueprint $table) {
            $table->date('date_embauche')->nullable()->after('zone_travail');
            $table->string('zone_travail')->nullable()->change();
        });

        Schema::table('controlleurs', function (Blueprint $table) {
            $table->date('date_embauche')->nullable()->after('zone_controle');
            $table->string('badge_number')->nullable()->change();
            $table->string('zone_controle')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('date_embauche');
        });

        Schema::table('chauffeurs', function (Blueprint $table) {
            $table->dropColumn('date_embauche');
            $table->string('numero_permis')->nullable(false)->change();
            $table->date('date_expiration_permis')->nullable(false)->change();
        });

        Schema::table('receveurs', function (Blueprint $table) {
            $table->dropColumn('date_embauche');
            $table->string('zone_travail')->nullable(false)->change();
        });

        Schema::table('controlleurs', function (Blueprint $table) {
            $table->dropColumn('date_embauche');
            $table->string('badge_number')->nullable(false)->change();
            $table->string('zone_controle')->nullable(false)->change();
        });
    }
};
