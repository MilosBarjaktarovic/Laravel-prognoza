<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class UserCityController extends Controller
{
    public function add($cityId)
    {
        $user = auth()->user();

        if ($user->cities->contains($cityId)) {

            $user->cities()->detach($cityId);

            return back()->with('success', 'Grad uklonjen!');
        }

        $user->cities()->attach($cityId);

        return back()->with('success', 'Grad dodat!');
    }

    public function myCities()
    {
        $cities = auth()->user()
            ->cities()
            ->with('forecasts')
            ->get();

        return view('my-cities', compact('cities'));
    }
}
