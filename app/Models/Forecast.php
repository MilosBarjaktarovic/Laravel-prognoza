<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\City;

class Forecast extends Model
{
    use HasFactory;

    protected $fillable = [
        'city_id',
        'temperature',
        'date',
        'weather_type',
        'probability'
    ];

    const WEATHER_TYPES = ['sunny', 'cloudy', 'rainy', 'stormy'];


    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
