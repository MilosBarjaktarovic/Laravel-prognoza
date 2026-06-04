<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Forecast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ForecastController extends Controller
{
    public function index(Request $request)

    {

        $cityName = ucfirst(strtolower(trim($request->city)));

        if (!$cityName) {
            return back()->with('error', 'Unesite ime grada!');
        }

        $city = City::firstOrCreate([
            'name' => $cityName
        ]);

        $todayForecast = Forecast::where('city_id', $city->id)
            ->whereDate('date', today())
            ->first();

        if (!$todayForecast) {

            $response = Http::get(
                'http://api.weatherapi.com/v1/current.json',

                [
                    'key' => env('WEATHER_API_KEY'),
                    'q' => $cityName . ', Serbia',
                ]
            );

            $data = $response->json();


            if (!isset($data['current'])) {
                return back()->with('error', 'City not found!');
            }

            Forecast::create([
                'city_id' => $city->id,
                'temperature' => $data['current']['temp_c'],
                'weather_type' => strtolower($data['current']['condition']['text']),
                'probability' => 0,
                'date' => today(),
            ]);
        }

        $city->load('forecasts');

        return view('forecast', compact('city'));
    }

}
