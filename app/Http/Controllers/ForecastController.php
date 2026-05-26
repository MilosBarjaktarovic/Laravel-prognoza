<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ForecastController extends Controller
{
    public function index(Request $request)
    {
        $city = $request->city;

        $key = env('WEATHER_API_KEY');

        $response = Http::get(
            'http://api.weatherapi.com/v1/current.json',
            [
                'key' => $key,
                'q' => $city,
            ]
        );

        $weather = $response->json();

        return view('forecast', compact('weather'));
    }

    public function store()
    {

    }
}
