<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Services\OpenWeatherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlaceController extends Controller
{
    /**
     * Show the list of the user's places.
     */
    public function index(Request $request): View
    {
        $places = $request->user()
            ->places()
            ->orderByPivot('is_favorite', 'desc')
            ->orderBy('name')
            ->get();

        return view('places.index', [
            'places' => $places,
        ]);
    }

    /**
     * Add a place to the user's list.
     */
    public function store(Request $request, OpenWeatherService $weatherService): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        // Find the real city (name, country, latitude, longitude) with OpenWeather
        $coordinates = $weatherService->getCoordinatesCity($validated['name']);

        if (! $coordinates) {
            return back()
                ->withInput()
                ->withErrors(['name' => "La ville « {$validated['name']} » est introuvable."]);
        }

        // One single row per city in the places table, shared by every user
        $place = Place::firstOrCreate(
            ['slug' => Str::slug($coordinates['name'].' '.$coordinates['country'])],
            [
                'name' => $coordinates['name'],
                'latitude' => $coordinates['lat'],
                'longitude' => $coordinates['lon'],
            ]
        );

        // Link the city to the user without creating a duplicate
        $request->user()->places()->syncWithoutDetaching([$place->id]);

        return redirect()
            ->route('places.index')
            ->with('status', "{$place->name} a été ajoutée à vos villes.");
    }

    /**
     * Remove a place from the user's list.
     */
    public function destroy(Request $request, Place $place): RedirectResponse
    {
        $request->user()->places()->detach($place->id);

        return redirect()
            ->route('places.index')
            ->with('status', "{$place->name} a été retirée de vos villes.");
    }

    /**
     * Mark a place as the user's one and only favorite.
     */
    public function favorite(Request $request, Place $place): RedirectResponse
    {
        $user = $request->user();

        // The place must be in the user's list, otherwise 404
        $user->places()->findOrFail($place->id);

        // Both updates succeed together or not at all
        DB::transaction(function () use ($user, $place) {
            // 1. No favorite anymore for this user
            DB::table('place_user')
                ->where('user_id', $user->id)
                ->update(['is_favorite' => false]);

            // 2. Only this place becomes the favorite
            $user->places()->updateExistingPivot($place->id, ['is_favorite' => true]);
        });

        return redirect()
            ->route('places.index')
            ->with('status', "{$place->name} est maintenant votre ville favorite.");
    }

    /**
     * Turn the forecast email on or off for a place.
     */
    public function toggleForecast(Request $request, Place $place): RedirectResponse
    {
        $user = $request->user();

        $userPlace = $user->places()->findOrFail($place->id);
        $sendForecast = ! $userPlace->pivot->send_forecast;

        $user->places()->updateExistingPivot($place->id, ['send_forecast' => $sendForecast]);

        return redirect()
            ->route('places.index')
            ->with('status', $sendForecast
                ? "Vous recevrez les prévisions de {$place->name} par mail."
                : "Vous ne recevrez plus les prévisions de {$place->name}.");
    }
}