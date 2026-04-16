<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;

class ForecastController extends Controller
{
  public function index(){
      $cities = City::with('forecasts')->get();

      return view('forecast',  compact('cities'));
  }
}
