<x-app-layout>
    <div class="py-12">
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gray-800 text-center py-4">
                <h2 class="text-white text-xl font-bold">CARTE PROFESSIONNELLE</h2>
            </div>
            <div class="p-6">
                <div class="flex items-center space-x-5">
                    <div class="flex-shrink-0">
                        <img class="h-24 w-24 rounded-full object-cover" src="{{ $employe->profile_photo_url }}" alt="Photo de {{ $employe->name }}">
                    </div>
                    <div class="flex-1">
                        <div class="text-xl font-bold text-gray-900">{{ $employe->name }}</div>
                        <p class="text-gray-500">{{ ucfirst($employe->role) }}</p>
                    </div>
                </div>
                <div class="mt-6 border-t border-gray-200 pt-4">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $employe->email }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Téléphone</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $employe->telephone }}</dd>
                        </div>
                        @if ($employe->embauche_date)
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Embauché le</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ \Carbon\Carbon::parse($employe->embauche_date)->format('d/m/Y') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
            <div class="bg-indigo-600 text-center py-2">
                <p class="text-white text-sm font-semibold">Bus Laravel</p>
            </div>
        </div>
    </div>
</x-app-layout>
