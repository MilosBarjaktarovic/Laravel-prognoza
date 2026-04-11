<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\CityTemperature;
use Illuminate\Database\Seeder;

class WeatherSeeder extends Seeder
{
    public function run(): void
    {
        $cities = City::all();

        foreach ($cities as $city) {

            $exists = CityTemperature::where('city', $city->name)->first();

            if ($exists !== null) {
                $this->command->error('City ' . $city->name . ' already has a temperature. Skipping.');
                continue;
            }

            CityTemperature::create([
                'city' => $city->name,
                'temperature' => rand(15, 30),
            ]);
        }
    }
}
