<?php

namespace Database\Seeders;

use App\Models\Forecast;
use Illuminate\Database\Seeder;

class ForecastSeeder extends Seeder
{
    public function run()
    {
        $cities = \App\Models\City::all();

        foreach ($cities as $city) {

            // početna temperatura
            $temp = rand(15, 30);
            $temp = max(15, min(30, $temp));

            for ($i = 1; $i <= 5; $i++) {

                // temperatura ide gore/dole malo (realno)
                $temp += rand(-2, 2);
                $weatherTypes = Forecast::WEATHER_TYPES[rand(0,2)];
                $probability = null;

                if($weatherTypes == 'rainy' || $weatherTypes == 'snowy'){
                    $probability = rand(1, 100);
                }
                Forecast::create([
                    'city_id' => $city->id,
                    'temperature' => $temp,
                    'date' => now()->addDays($i)->toDateString(),
                    'weather_type' => $weatherTypes,
                    'probability' => $probability
                ]);
            }
        }
    }
}
