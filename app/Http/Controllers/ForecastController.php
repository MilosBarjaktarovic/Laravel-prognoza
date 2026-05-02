<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Forecast;
use Illuminate\Http\Request;

class ForecastController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $cities = City::with(['forecasts' => function ($query) {
            $query->orderBy('date', 'asc');
        }])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%$search%");
            })
            ->get();

        return view('forecast', compact('cities', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'temperature' => 'required|numeric',
            'weather_type' => 'required|in:sunny,rain,snow,cloudy', // 👈 DODATO
            'probability' => 'nullable|integer|min:0|max:100',
            'date' => 'required|date',
        ]);

        Forecast::create([
            'city_id' => $request->city_id,
            'temperature' => $request->temperature,
            'weather_type' => $request->weather_type,
            'probability' => $request->probability,
            'date' => $request->date,
        ]);

        return redirect('/forecast');
    }
}
