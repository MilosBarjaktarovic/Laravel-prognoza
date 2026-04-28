<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Forecast;

class ForecastSeeder extends Seeder
{
    public function run()
    {
        $cities = \App\Models\City::all();

        foreach ($cities as $city) {

            $lastTemp = rand(10, 25); // prva temperatura

            for ($i = 0; $i < 5; $i++) {

                $types = ['sunny', 'cloudy', 'rain', 'snow'];
                $type = collect($types)->random();

                // BONUS: nova temperatura max ±5
                $temp = rand($lastTemp - 5, $lastTemp + 5);

                // ograničenja po tipu vremena
                if ($type == 'cloudy') {
                    $temp = min($temp, 15);
                } elseif ($type == 'rain') {
                    $temp = min($temp, 30);
                } elseif ($type == 'snow') {
                    $temp = min($temp, 1);
                }

                // da ne ide ispod -10
                $temp = max($temp, -10);

                Forecast::create([
                    'city_id' => $city->id,
                    'temperature' => $temp,
                    'weather_type' => $type,
                    'probability' => rand(0, 100),
                    'date' => now()->addDays($i),
                ]);

                $lastTemp = $temp; // pamti za sledeći krug
            }
        }
    }
}
