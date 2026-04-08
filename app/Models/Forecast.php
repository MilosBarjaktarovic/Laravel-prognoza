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
        'date'
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
