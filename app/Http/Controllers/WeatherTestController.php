<?php

namespace App\Http\Controllers;

use App\Services\OpenWeatherService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WeatherTestController extends Controller
{
    /**
     * Show weather testing page and execute test requests.
     */
    public function index(Request $request, OpenWeatherService $weatherService): View
    {
        $city = $request->query('city', 'Dijon');
        $currentWeather = null;
        $forecast = null;
        $coordinates= null;
        $error = null;

        if ($request->has('city')) {
            $currentWeather = $weatherService->getCurrentWeather($city);
            $forecast = $weatherService->getWeatherForecast($city);
            $coordinates = $weatherService->getCoordinatesCity($city);

            if (!$currentWeather && !$forecast) {
                $error = "Unable to retrieve weather data for '{$city}'. Please check the city name or API key.";
            }
        }

        return view('weather-test', [
            'city' => $city,
            'currentWeather' => $currentWeather,
            'forecast' => $forecast,
            'coordinates'=> $coordinates,
            'error' => $error,
        ]);
    }
}