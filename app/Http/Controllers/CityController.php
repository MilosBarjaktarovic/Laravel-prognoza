<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::all();
        return view('admin.cities', compact('cities'));
    }

    public function create()
    {
        return view('admin.add-city');
    }

    public function store(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:255|unique:cities,name',

        ]);

        City::firstOrCreate([
            'name' => $request->city,
        ]);


        return redirect()->route('cities.index')->with('success', 'Grad je dodat!');
    }

    public function edit($id)
    {
        $city = City::findOrFail($id);
        return view('admin.edit-city', compact('city'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'city' => 'required|string|max:255',
            'temperature' => 'required|integer',
        ]);

        $city = City::findOrFail($id);
        $city->update([
            'name' => $request->city,
        ]);

        return redirect()->route('cities.index')->with('success', 'Grad je ažuriran!');
    }

    public function destroy($id)
    {
        $city = City::findOrFail($id);
        $city->delete();

        return redirect()->route('cities.index')->with('success', 'Grad je obrisan!');
    }

    public function showDate(){
        $forecasts = \App\Models\Forecast::with('city')->get();
        $today = now();

        return view('prognoza', compact('forecasts', 'today'));
    }
}
