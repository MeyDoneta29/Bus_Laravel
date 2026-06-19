<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de Bord - Administrateur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Card 1: Tickets Vendus -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900">Tickets Vendus Aujourd'hui</h3>
                        <p class="mt-2 text-3xl font-bold text-gray-700">{{ $tickets_vendus }}</p>
                    </div>

                    <!-- Card 2: Nouveaux Clients -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900">Nouveaux Abonnés</h3>
                        <p class="mt-2 text-3xl font-bold text-gray-700">{{ $nouveaux_clients }}</p>
                    </div>

                    <!-- Card 3: Chiffre d'Affaire -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900">Chiffre d'Affaire Journalier</h3>
                        <p class="mt-2 text-3xl font-bold text-gray-700">{{ number_format($chiffre_affaire, 2, ',', ' ') }} FCFA</p>
                    </div>

                    <!-- Card 4: Nombre d'Employés -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900">Nombre d'Employés</h3>
                        <p class="mt-2 text-3xl font-bold text-gray-700">{{ $nombre_employes }}</p>
                    </div>
                </div>
        </div>
    </div>
</x-app-layout>
