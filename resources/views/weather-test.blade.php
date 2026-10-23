<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('OpenWeather Testing Console') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Search Form Card -->
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <header>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        {{ __('Test Weather & Forecast API') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ __('Enter a city name to query OpenWeather endpoints with caching.') }}
                    </p>
                </header>

                <form method="GET" action="{{ route('weather.test') }}" class="mt-6 flex flex-wrap gap-4 items-center">
                    <input 
                        type="text" 
                        name="city" 
                        value="{{ old('city', $city) }}" 
                        placeholder="City name (e.g. Dijon, Paris, London)" 
                        required
                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm w-72"
                    />
                    <button type="submit" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                        {{ __('Fetch Weather') }}
                    </button>
                </form>

                @if($error)
                    <div class="mt-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        {{ $error }}
                    </div>
                @endif
            </div>

            <!-- Current Weather Card -->
            @if($currentWeather)
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        {{ __('Current Weather for') }}: {{ $currentWeather['name'] ?? $city }} ({{ $currentWeather['sys']['country'] ?? '' }})
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <span class="block text-sm text-gray-500 dark:text-gray-300">{{ __('Temperature') }}</span>
                            <span class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $currentWeather['main']['temp'] ?? '-' }} °C</span>
                        </div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <span class="block text-sm text-gray-500 dark:text-gray-300">{{ __('Condition') }}</span>
                            <span class="text-2xl font-bold text-gray-800 dark:text-gray-100 capitalize">{{ $currentWeather['weather'][0]['description'] ?? '-' }}</span>
                        </div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <span class="block text-sm text-gray-500 dark:text-gray-300">{{ __('Humidity') }}</span>
                            <span class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $currentWeather['main']['humidity'] ?? '-' }} %</span>
                        </div>
                    </div>

                </div>
            @endif

          
        </div>
    </div>
</x-app-layout>