<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Forecast;
use Illuminate\Http\Request;

class ForecastController extends Controller
{
    // 📄 PRIKAZ STRANICE
    public function index()
    {
        // uzmi sve gradove + njihove prognoze
        $cities = City::with('forecasts')->get();

        return view('forecast', compact('cities'));
    }

    // 💾 ČUVANJE PODATAKA IZ FORME
    public function store(Request $request)
    {
        // (opciono ali preporučeno) validacija
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'temperature' => 'required|numeric',
            'weather_type' => 'required|in:sunny,rain,snow',
            'probability' => 'nullable|integer|min:0|max:100',
            'date' => 'required|date',
        ]);

        // upis u bazu
        Forecast::create([
            'city_id' => $request->city_id,
            'temperature' => $request->temperature,
            'weather_type' => $request->weather_type,
            'probability' => $request->probability,
            'date' => $request->date,
        ]);

        // vrati nazad na stranicu
        return redirect('/forecast')->with('success', 'Uspešno sačuvano!');
    }
}
