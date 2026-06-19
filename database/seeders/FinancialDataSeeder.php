<?php

namespace Database\Seeders;

use App\Models\Abonnement;
use App\Models\Client;
use App\Models\Facture;
use App\Models\Ligne;
use App\Models\Paiement;
use App\Models\Receveur;
use App\Models\Section;
use App\Models\Souscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FinancialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Création des données de base si elles n'existent pas
        $ligne = Ligne::firstOrCreate(
            ['nom_ligne' => 'Ligne démo'],
            [
                'point_depart' => 'Terminus A',
                'point_arrivee' => 'Terminus B',
                'distance_km' => 15.5,
            ]
        );

        $section = Section::firstOrCreate(
            ['nom_section' => 'Section démo'],
            ['montant_section' => 250]
        );

        $receveurUser = User::firstOrCreate(
            ['email' => 'receveur.demo@example.com'],
            [
                'name' => 'Receveur Démo',
                'role' => 'receveur',
                'password' => Hash::make('password'),
                'telephone' => '123456789',
            ]
        );
        $receveur = Receveur::firstOrCreate(['user_id' => $receveurUser->id]);

        $clientUser = User::firstOrCreate(
            ['email' => 'client.demo@example.com'],
            [
                'name' => 'Client Démo',
                'role' => 'client',
                'password' => Hash::make('password'),
                'telephone' => '987654321',
            ]
        );
        // The clients table does not have a user_id. We'll create a demo client based on the migration.
        $client = Client::firstOrCreate(
            ['nom' => 'Démo', 'prenom' => 'Client'],
            [
                'date_naissance' => '1990-01-01',
                'validite_abonnement' => now()->addYear(),
            ]
        );

        $abonnement = Abonnement::firstOrCreate(
            ['type_abonnement' => 'Mensuel Démo'],
            [
                'prix' => 5000,
                'description' => 'Abonnement mensuel de démo',
                'avantages' => 'Voyages illimités',
            ]
        );

        $souscription = Souscription::firstOrCreate(
            ['client_id' => $client->id, 'abonnement_id' => $abonnement->id],
            [
                'date_debut' => now()->subYear(),
                'date_fin' => now()->addYear(),
                'etat' => 'actif',
            ]
        );

        // Génération des données financières pour les 12 derniers mois
        for ($i = 0; $i < 12; $i++) {
            $date = Carbon::now()->subMonths($i);

            // Ventes de tickets
            for ($j = 0; $j < rand(20, 80); $j++) {
                Facture::create([
                    'ligne_id' => $ligne->id,
                    'section_id' => $section->id,
                    'receveur_id' => $receveur->id,
                    'montant' => rand(100, 500),
                    'date_facture' => $date->copy()->setDay(rand(1, 28)),
                ]);
            }

            // Paiements d'abonnements
            for ($k = 0; $k < rand(5, 20); $k++) {
                Paiement::create([
                    'souscription_id' => $souscription->id,
                    'ligne_id' => $ligne->id,
                    'montant_paye' => $abonnement->prix,
                    'date_paiement' => $date->copy()->setDay(rand(1, 28)),
                    'mode_paiement' => 'cash',
                    'statut_paiement' => 'completed',
                ]);
            }
        }
    }
}
