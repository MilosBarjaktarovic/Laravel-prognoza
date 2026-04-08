<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Forecast;

class ForecastSeeder extends Seeder
{
    public function run()
    {
        $cities = City::all();

        foreach ($cities as $city) {
            for ($i = 0; $i < 5; $i++) {
                Forecast::create([
                    'city_id' => $city->id,
                    'temperature' => rand(10, 35),
                    'date' => now()->addDays($i)->toDateString()
                ]);
            }
        }
    }
}
