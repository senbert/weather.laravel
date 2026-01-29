<?php


use App\Http\Controllers\Api\WeatherController;
use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index']);


Route::get('/api/weather', [WeatherController::class, 'weather']);
