<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p>{{ __("You're logged in!") }}</p>
                </div>
            </div>

            {{-- The user's favorite city --}}
            @php
                $favorite = auth()->user()->places()->wherePivot('is_favorite', true)->first();
            @endphp

            <div class="p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg text-gray-900 dark:text-gray-100">
                <h3 class="text-lg font-semibold mb-2">{{ __('Ma ville favorite') }}</h3>

                @if ($favorite)
                    <p>★ {{ $favorite->name }}</p>
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Aucune ville favorite pour le moment.') }}</p>
                @endif

                <a href="{{ route('places.index') }}" class="inline-block mt-4 text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                    {{ __('Gérer mes villes') }} &rarr;
                </a>
            </div>
        </div>
    </div>
</x-app-layout>