<div>
    {{-- Care about people's approval and you will be their prisoner. --}}
    <form wire:submit.prevent="saveLigne">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nom de la ligne -->
            <div class="col-span-1">
                <label for="nom_ligne" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Nom de la ligne</label>
                <input id="nom_ligne" type="text" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" wire:model.defer="nom_ligne" autocomplete="off">
                @error('nom_ligne') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Distance (km) -->
            <div class="col-span-1">
                <label for="distance_km" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Distance (km)</label>
                <input id="distance_km" type="number" step="0.01" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" wire:model.defer="distance_km" autocomplete="off">
                @error('distance_km') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Point de départ -->
            <div class="md:col-span-2">
                <label for="point_depart" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Point de départ</label>
                <input id="point_depart" type="text" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" wire:model.defer="point_depart" autocomplete="off">
                @error('point_depart') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Point d'arrivée -->
            <div class="md:col-span-2">
                <label for="point_arrivee" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Point d'arrivée</label>
                <input id="point_arrivee" type="text" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" wire:model.defer="point_arrivee" autocomplete="off">
                @error('point_arrivee') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                Enregistrer la Ligne
            </button>
        </div>
    </form>
</div>
