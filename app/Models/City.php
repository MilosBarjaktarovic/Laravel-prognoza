<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Forecast;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class City extends Model
{
    protected $fillable = ['name'];

    public function forecasts()

    {
        return $this->hasMany(Forecast::class);
    }



}
