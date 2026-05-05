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

            $lastTemp = rand(10, 25);

            for ($i = 0; $i < 5; $i++) {

                $types = ['sunny', 'cloudy', 'rain', 'snow'];
                $type = collect($types)->random();

                $temp = rand($lastTemp - 5, $lastTemp + 5);
                $temp = max(-10, min(35, $temp));

                Forecast::create([
                    'city_id' => $city->id,
                    'temperature' => $temp,
                    'weather_type' => $type,
                    'probability' => rand(0, 100),
                    'date' => now()->addDays($i),
                ]);

                $lastTemp = $temp;
            }
        }
    }
}
