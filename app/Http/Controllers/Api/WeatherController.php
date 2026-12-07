<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CoordinatesResource;
use App\Http\Resources\CurrentWeatherResource;
use App\Http\Resources\ForecastResource;
use App\Services\OpenWeatherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    /**
     * Get the current weather for a place.
     */
    public function current(Request $request, OpenWeatherService $weatherService): CurrentWeatherResource|JsonResponse
    {
        $validated = $request->validate([
            'place' => ['required', 'string'],
        ]);

        $weather = $weatherService->getCurrentWeather($validated['place']);

        if (! $weather) {
            return response()->json(['message' => 'Place not found.'], 404);
        }

        return new CurrentWeatherResource($weather);
    }

    /**
     * Get the weather forecast for a place.
     */
    public function forecast(Request $request, OpenWeatherService $weatherService): ForecastResource|JsonResponse
    {
        $validated = $request->validate([
            'place' => ['required', 'string'],
        ]);

        $forecast = $weatherService->getWeatherForecast($validated['place']);

        if (! $forecast) {
            return response()->json(['message' => 'Place not found.'], 404);
        }

        return new ForecastResource($forecast);
    }

    /**
     * Get the geographic coordinates of a place.
     */
    public function coordinates(Request $request, OpenWeatherService $weatherService): CoordinatesResource|JsonResponse
    {
        $validated = $request->validate([
            'place' => ['required', 'string'],
        ]);

        $coordinates = $weatherService->getCoordinatesCity($validated['place']);

        if (! $coordinates) {
            return response()->json(['message' => 'Place not found.'], 404);
        }

        return new CoordinatesResource($coordinates);
    }
}