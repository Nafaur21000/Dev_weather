<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ForecastResource extends JsonResource
{
    /**
     * Transform the OpenWeather forecast response into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'place' => $this->resource['city']['name'],
            'country' => $this->resource['city']['country'],
            'forecast' => collect($this->resource['list'])->map(fn (array $item) => [
                'date' => $item['dt_txt'],
                'temperature' => $item['main']['temp'],
                'humidity' => $item['main']['humidity'],
                'description' => $item['weather'][0]['description'],
                'icon' => $item['weather'][0]['icon'],
            ]),
        ];
    }
}
