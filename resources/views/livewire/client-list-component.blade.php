<div class="w-full px-0">
  <!-- Add/Edit Modal -->
  @if($isOpen)
  <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
      <div class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
        <form>
          <div class="bg-white dark:bg-slate-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="">
              <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white" id="modal-title">
                {{ $clientId ? 'Modifier le client' : 'Ajouter un client' }}
              </h3>
              <div class="mt-4 space-y-4">
                <div>
                  <label for="prenom" class="block text-sm font-medium text-gray-700 dark:text-black">Prénom</label>
                  <input type="text" wire:model.defer="prenom" id="prenom" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-slate-700 dark:text-white rounded-md shadow-sm">
                  @error('prenom') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                  <label for="nom" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom</label>
                  <input type="text" wire:model.defer="nom" id="nom" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-slate-700 dark:text-white rounded-md shadow-sm">
                  @error('nom') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                  <label for="date_naissance" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date de naissance</label>
                  <input type="date" wire:model.defer="date_naissance" id="date_naissance" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-slate-700 dark:text-white rounded-md shadow-sm">
                  @error('date_naissance') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                  <label for="validite_abonnement" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Validité de l'abonnement</label>
                  <input type="date" wire:model.defer="validite_abonnement" id="validite_abonnement" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-slate-700 dark:text-white rounded-md shadow-sm">
                  @error('validite_abonnement') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 dark:bg-slate-900 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <button wire:click.prevent="store()" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">
              Sauvegarder
            </button>
            <button wire:click="closeModal()" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-slate-700 dark:text-gray-200 text-base font-medium text-gray-700 hover:bg-gray-50 dark:hover:bg-slate-600 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
              Annuler
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endif
  <div class="w-full">
    <!-- Tableau des clients -->
    <div class="bg-white shadow-lg rounded-2xl dark:bg-slate-850 overflow-hidden">
      <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        @if (session()->has('message'))
          <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
          </div>
        @endif
        <div class="flex justify-between items-center">
          <h6 class="text-lg font-bold text-gray-800 dark:text-white">Liste des clients</h6>
          <button wire:click="create()" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition-colors duration-200">
            <i class="fas fa-plus mr-2"></i>
            Ajouter un client
          </button>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 dark:bg-slate-700">
            <tr>
              <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">PROFIL</th>
              <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">DATE NAISSANCE</th>
              <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">VALIDITÉ ABONNEMENT</th>
              <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">STATUT</th>
              <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">INSCRIT</th>
              <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ACTIONS</th>
            </tr>
          </thead>
          <tbody class="bg-white dark:bg-slate-850 divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($clients as $client)
              <tr class="hover:bg-gray-50 dark:hover:bg-slate-800 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                        <span class="text-white font-medium"><i class="fa fa-user"></i></span>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-sm text-gray-500 dark:text-black">{{ $client->prenom }} {{ $client->nom }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-black">{{ \Carbon\Carbon::parse($client->date_naissance)->format('d/m/Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-black">{{ \Carbon\Carbon::parse($client->validite_abonnement)->format('d/m/Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                  @if(\Carbon\Carbon::parse($client->validite_abonnement)->isFuture())
                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                      <i class="fas fa-circle mr-1 text-green-500"></i>
                      Actif
                    </span>
                  @else
                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100">
                      <i class="fas fa-circle mr-1 text-red-500"></i>
                      Expiré
                    </span>
                  @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $client->created_at->format('d/m/Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                  <div class="flex justify-center space-x-2">
                    <button wire:click="edit({{ $client->id }})" class="inline-flex items-center px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-md transition-colors duration-200">
                      <i class="fas fa-edit mr-1"></i>
                      Modifier
                    </button>
                    <button 
                        wire:click="delete({{ $client->id }})" 
                        wire:confirm="Êtes-vous sûr de vouloir supprimer ce client ?"
                        class="inline-flex items-center px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-md transition-colors duration-200">
                      <i class="fas fa-trash mr-1"></i>
                      Supprimer
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                  <div class="flex flex-col items-center">
                    <i class="fas fa-users text-4xl mb-2 text-gray-300"></i>
                    <p class="text-sm">Aucun client trouvé</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
