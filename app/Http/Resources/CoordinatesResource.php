<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CoordinatesResource extends JsonResource
{
    /**
     * Transform the OpenWeather geocoding response into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'place' => $this->resource['name'],
            'country' => $this->resource['country'],
            'latitude' => $this->resource['lat'],
            'longitude' => $this->resource['lon'],
        ];
    }
}