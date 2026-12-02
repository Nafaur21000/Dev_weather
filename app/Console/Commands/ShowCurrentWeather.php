<?php

namespace App\Console\Commands;

use App\Services\OpenWeatherService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('weather:current {city : The name of the city}')]
#[Description('Display the current weather for a city')]
class ShowCurrentWeather extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(OpenWeatherService $weatherService): int
    {
        $city = $this->argument('city');
        $weather = $weatherService->getCurrentWeather($city);

        if (! $weather) {
            $this->error("Unable to retrieve weather for '{$city}'.");

            return self::FAILURE;
        }

        $this->info("Current weather in {$weather['name']} ({$weather['sys']['country']})");

        $this->table(
            ['Temperature', 'Feels like', 'Condition', 'Humidity', 'Wind'],
            [[
                round($weather['main']['temp']).' °C',
                round($weather['main']['feels_like']).' °C',
                $weather['weather'][0]['description'],
                $weather['main']['humidity'].' %',
                $weather['wind']['speed'].' m/s',
            ]]
        );

        return self::SUCCESS;
    }
}
