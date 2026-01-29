<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use JetBrains\PhpStorm\NoReturn;

class WeatherController extends Controller
{

    public function weather(Request $request)
    {
        $city = $request->get('city');

        if (!$city) {
            return response()->json(['error' => 'Город не указан'], 422);
        }

        // Запрос к OpenWeatherMap
        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q'     => $city,
            'appid' => env('WEATHER_API_KEY'), // твой ключ
            'units' => 'metric',
            'lang'  => 'ru',
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Не удалось получить данные о погоде'], 500);
        }

        return response()->json($response->json());
    }
}
