<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ ('OpenWeather Testing Console') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Search Form Card -->
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <header>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        {{ ('Test Weather & Forecast API') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ ('Enter a city name to query OpenWeather endpoints with caching.') }}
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
                        {{ ('Fetch Weather') }}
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
                        {{ ('Current Weather for') }}: {{ $currentWeather['name'] ?? $city }} ({{ $currentWeather['sys']['country'] ?? '' }})
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <span class="block text-sm text-gray-500 dark:text-gray-300">{{ ('Temperature') }}</span>
                            <span class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $currentWeather['main']['temp'] ?? '-' }} °C</span>
                        </div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <span class="block text-sm text-gray-500 dark:text-gray-300">{{ ('Condition') }}</span>
                            <span class="text-2xl font-bold text-gray-800 dark:text-gray-100 capitalize">{{ $currentWeather['weather'][0]['description'] ?? '-' }}</span>
                        </div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <span class="block text-sm text-gray-500 dark:text-gray-300">{{ ('Humidity') }}</span>
                            <span class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $currentWeather['main']['humidity'] ?? '-' }} %</span>
                        </div>
                    </div>

                    {{-- Save this city in the user's list --}}
                    <form method="POST" action="{{ route('places.store') }}">
                        @csrf
                        <input type="hidden" name="name" value="{{ $city }}">
                        <x-primary-button>{{ __('Ajouter à mes villes') }}</x-primary-button>
                    </form>

                </div>
            @endif

            <!-- Forecast Weather Card -->
            @if($forecast)
                <div class="p-4 sm:p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg mt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        {{ ('Forecast Weather for') }}: {{ $forecast['city']['name'] ?? $city }} ({{ $forecast['city']['country'] ?? '' }})
                    </h3>

                     <!-- Display only the first 5 upcoming intervals -->
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                        @foreach(array_slice($forecast['list'], 0, 5) as $item)
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg text-center">
                            {{-- Time format (e.g., 15:00) --}}
                            <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400">
                            {{ \Carbon\Carbon::parse($item['dt_txt'])->format('H:i') }}
                            </span>

                            {{-- Temperature --}}
                            <span class="block text-xl font-bold text-gray-800 dark:text-gray-100 my-1">
                            {{ round($item['main']['temp']) }}°C
                            </span>

                            {{-- Short description --}}
                            <span class="block text-xs text-gray-600 dark:text-gray-300 capitalize truncate">
                                {{ $item['weather'][0]['description'] ?? '-' }}
                            </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($coordinates)
                <div class="p-4 sm:p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg mt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                    {{ ('Coordinates for') }}: {{ $coordinates['name'] ?? $city }} ({{ $coordinates['country'] ?? '' }})
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 my-6">
                        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                                {{ ('Longitude') }}
                            </h3>
                            
                            <div>
                            <span class="text-lg font-bold text-gray-800 dark:text-gray-100">{{ $coordinates['lon'] ?? '-'  }}°</span>
                            </div>
                        </div>

                        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                                {{ ('Latitude') }}
                            </h3>
                            
                            <div>
                            <span class="text-lg font-bold text-gray-800 dark:text-gray-100">{{ $coordinates['lat'] ?? '-' }}°</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

          
        </div>
    </div>
</x-app-layout>