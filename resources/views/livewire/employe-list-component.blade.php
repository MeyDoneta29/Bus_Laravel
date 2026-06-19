<div>
  <!-- Tableau des employés -->
  <div class="bg-white shadow-lg rounded-2xl dark:bg-slate-850">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
      @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
          <span class="block sm:inline">{{ session('message') }}</span>
        </div>
      @endif
      <h6 class="text-lg font-bold text-gray-800 dark:text-white">Liste des employés</h6>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-slate-700">
          <tr>
            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">PROFIL</th>
            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">MAIL</th>
            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">TÉLÉPHONE</th>
            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">FONCTION</th>
            <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">STATUT</th>
            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">EMBAUCHÉ</th>
            <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap">ACTIONS</th>
          </tr>
        </thead>
        <tbody class="bg-white dark:bg-slate-850 divide-y divide-gray-200 dark:divide-gray-700">
          @forelse($employes as $employe)
            <tr class="hover:bg-gray-50 dark:hover:bg-slate-800 transition-colors">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10">
                    <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white">
                      <i class="fa fa-user"></i>
                    </div>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $employe->name }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $employe->email }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $employe->telephone }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $employe->role }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-center">
                <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 rounded-full bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                  <svg class="mr-1.5 h-2 w-2 text-green-500" fill="currentColor" viewBox="0 0 8 8">
                    <circle cx="4" cy="4" r="3" />
                  </svg>
                  Actif
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ \Carbon\Carbon::parse($employe->date_embauche ?? $employe->created_at)->format('d/m/Y') }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-center">
                <div class="flex items-center justify-center space-x-2">
                  <a href="{{ route('admin.employe-card', ['id' => $employe->id]) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-emerald-500 rounded-md shadow-sm hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-colors">
                      <i class="fas fa-id-card mr-1"></i>
                      <span>Visualiser</span>
                  </a>
                  <a href="{{ route('admin.employe-update', ['id' => $employe->id]) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-sky-500 rounded-md shadow-sm hover:bg-sky-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 transition-colors">
                    <i class="fas fa-edit mr-1"></i>
                    <span>Modifier</span>
                  </a>
                  <button wire:click="deleteEmploye({{ $employe->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer cet employé ?" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-rose-500 rounded-md shadow-sm hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500 transition-colors">
                    <i class="fas fa-trash mr-1"></i>
                    <span>Supprimer</span>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                <div class="flex flex-col items-center justify-center h-48">
                  <i class="fas fa-users text-5xl mb-3 text-gray-300 dark:text-gray-600"></i>
                  <p class="text-lg font-medium">Aucun employé trouvé</p>
                  <p class="text-sm text-gray-400">La liste des employés est actuellement vide.</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($employes->hasPages())
    <div class="p-6 border-t border-gray-200 dark:border-gray-700">
      {{ $employes->links() }}
    </div>
    @endif
  </div>
</div>