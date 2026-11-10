<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class OpenWeatherService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = (string) config('services.openweather.key', env('OPENWEATHER_API_KEY', ''));
        $this->baseUrl = (string) config('services.openweather.url', 'https://api.openweathermap.org');
    }

    /**
     * Get current weather for a given city name.
     */
    public function getCurrentWeather(string $city): ?array
    {
        $cleanCity = strtolower(trim($city));
        $cacheKey = 'weather_current_' . $cleanCity;

        
        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($cleanCity) {
            $response = Http::get("{$this->baseUrl}/data/2.5/weather", [
                'q' => $cleanCity,
                'appid' => $this->apiKey,
                'units' => 'metric',
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        });
    }
    /**
     * Get 5-day weather forecast for a given city name.
     *

     */
    public function getWeatherForecast(string $city): ?array
    {
        $cleanCity = strtolower(trim($city));
        $cacheKey = 'weather_forecast_' . $cleanCity;

        // Cache forecast data for 30 minutes
        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($cleanCity) {
            $response = Http::get("{$this->baseUrl}/data/2.5/forecast", [
                'q' => $cleanCity,
                'appid' => $this->apiKey,
                'units' => 'metric',
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        });
    }   
    /**
     * Get geographic coordinates (lat, lon) for a given city name.
     */
    public function getCoordinatesCity(string $city): ?array 
    {
        $cleanCity = strtolower(trim($city));
        $cacheKey = 'geo_coordinates_' . $cleanCity;

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($cleanCity) {
            $response = Http::get("{$this->baseUrl}/geo/1.0/direct", [
                    'q'     => $cleanCity,
                    'limit' => 1,
                    'appid' => $this->apiKey,
                ]);

            if ($response->successful()) {
                $data = $response->json();

                return !empty($data) ? $data[0] : null;
            }

            return null;
        });    
    }
        

}

