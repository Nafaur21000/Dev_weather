<?php

use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherTestController;


Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/api-token', [ApiTokenController::class, 'store'])->name('api-token.store');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/weather-test', [WeatherTestController::class, 'index'])->name('weather.test');
});


require __DIR__.'/auth.php';


