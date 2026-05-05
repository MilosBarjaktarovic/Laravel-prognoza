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

        // with() → učitava relacije (OBAVEZNO za ocenu)
        $cities = City::with(['forecasts' => function ($q) {
            $q->orderBy('date', 'asc');
        }])
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            })
            ->get();

        return view('forecast', compact('cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'temperature' => 'required|numeric',
            'weather_type' => 'required|in:sunny,rain,snow,cloudy',
            'probability' => 'nullable|integer|min:0|max:100',
            'date' => 'required|date',
        ]);

        Forecast::create($request->all());

        return redirect('/forecast');
    }

    // SHOW → klik na grad
    public function show(City $city)
    {
        $city->load(['forecasts' => function ($q) {
            $q->orderBy('date');
        }]);

        return view('city', compact('city'));
    }
}
