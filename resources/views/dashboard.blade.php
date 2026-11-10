<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ ('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 space-y-4">
                    <p>{{ ("You're logged in !") }}</p>

                </div>
            </div>
        </div>

        <!-- Liste des lieux favoris de l'utilisateur connecté -->
        <div class="mt-6">
            <h3 class="text-lg font-bold mb-3">Mes lieux favoris</h3>

            @forelse(auth()->user()->places as $place)
                <div class="p-3 bg-white dark:bg-gray-800 rounded shadow mb-2 flex justify-between items-center">
                    <div>
                        <strong>{{ $place->name }}</strong>
                        <span class="text-xs text-gray-500 ml-2">
                            (Lat: {{ $place->latitude }}, Lon: {{ $place->longitude }})
                        </span>
                        <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded ml-2">
                            Favori: {{ $place->pivot->is_favorite ? 'Oui' : 'Non' }}
                        </span>
                    </div>

                    <!-- Formulaire pour supprimer le lieu via detach -->
                    <form action="{{ route('places.destroy', $place->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm">Supprimer</button>
                    </form>
                </div>
            @empty
                <p class="text-gray-500 text-sm">Aucun lieu favori enregistré.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>