<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = ['name'];

    // OneToMany → jedan grad ima više prognoza
    public function forecasts()
    {
        return $this->hasMany(Forecast::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_cities');
    }
}
