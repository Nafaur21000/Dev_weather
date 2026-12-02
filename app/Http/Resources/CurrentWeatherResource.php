<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CurrentWeatherResource extends JsonResource
{
    /**
     * Transform the OpenWeather current weather response into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'place' => $this->resource['name'],
            'country' => $this->resource['sys']['country'],
            'temperature' => $this->resource['main']['temp'],
            'feels_like' => $this->resource['main']['feels_like'],
            'humidity' => $this->resource['main']['humidity'],
            'description' => $this->resource['weather'][0]['description'],
            'icon' => $this->resource['weather'][0]['icon'],
            'wind_speed' => $this->resource['wind']['speed'],
        ];
    }
}
