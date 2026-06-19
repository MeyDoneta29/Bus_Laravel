<div>
    <form wire:submit.prevent="updateBus" class="space-y-6 bg-white p-8 rounded-lg shadow-md">
        <div class="text-center">
            <h2 class="text-2xl font-bold text-gray-800">Modifier le bus</h2>
            <p class="text-gray-500">Mettez à jour les informations du bus.</p>
        </div>

        <div>
            <label for="immatriculation" class="block text-sm font-medium text-gray-700">Immatriculation</label>
            <input type="text" id="immatriculation" wire:model="immatriculation" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            @error('immatriculation') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="marque" class="block text-sm font-medium text-gray-700">Marque</label>
            <input type="text" id="marque" wire:model="marque" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            @error('marque') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="capacite" class="block text-sm font-medium text-gray-700">Capacité</label>
            <input type="number" id="capacite" wire:model="capacite" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            @error('capacite') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="ligne_id" class="block text-sm font-medium text-gray-700">Ligne</label>
            <select id="ligne_id" wire:model="ligne_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Sélectionner une ligne</option>
                @foreach($lignes as $ligne)
                    <option value="{{ $ligne->id }}">{{ $ligne->nom_ligne }}</option>
                @endforeach
            </select>
            @error('ligne_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="status_id" class="block text-sm font-medium text-gray-700">Statut</label>
            <select id="status_id" wire:model="status_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Sélectionner un statut</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->id }}">{{ $status->nom }}</option>
                @endforeach
            </select>
            @error('status_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-end space-x-4">
             <a href="{{ route('admin.bus') }}" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Mettre à jour</button>
        </div>
    </form>
</div>
