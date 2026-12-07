<?php

use App\Http\Controllers\Api\WeatherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::get('/weather', [WeatherController::class, 'current'])->name('api.weather');
    Route::get('/forecast', [WeatherController::class, 'forecast'])->name('api.forecast');
    Route::get('/coordinates', [WeatherController::class, 'coordinates'])->name('api.coordinates');
});