<div>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
    <form wire:submit.prevent="saveBus">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Immatriculation -->
            <div class="col-span-1">
                <label for="immatriculation" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Immatriculation</label>
                <input id="immatriculation" type="text" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" wire:model.defer="immatriculation" autocomplete="off">
                @error('immatriculation') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Marque -->
            <div class="col-span-1">
                <label for="marque" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Marque</label>
                <input id="marque" type="text" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" wire:model.defer="marque" autocomplete="off">
                @error('marque') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Capacité -->
            <div class="col-span-1">
                <label for="capacite" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Capacité</label>
                <input id="capacite" type="number" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" wire:model.defer="capacite" autocomplete="off">
                @error('capacite') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Ligne -->
            <div class="col-span-1">
                <label for="ligne_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Ligne</label>
                <select id="ligne_id" wire:model.defer="ligne_id" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full">
                    <option value="">Sélectionner une ligne</option>
                    @foreach($lignes as $ligne)
                        <option value="{{ $ligne->id }}">{{ $ligne->nom_ligne }}</option>
                    @endforeach
                </select>
                @error('ligne_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Statut -->
            <div class="md:col-span-2">
                <label for="status_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Statut</label>
                <select id="status_id" wire:model.defer="status_id" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full">
                    <option value="">Sélectionner un statut</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}">{{ $status->nom }}</option>
                    @endforeach
                </select>
                @error('status_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                Enregistrer le Bus
            </button>
        </div>
    </form>
</div>
