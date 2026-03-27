<?php

namespace Database\Seeders;

use App\Models\CityTemperature;
use Illuminate\Database\Seeder;

class WeatherSeeder extends Seeder
{
    public function run(): void
    {
        $prognoza = [
            'Kladovo' => 32,
            'Zrenjanin' => 30,
            'Leskovac' => 28,
        ];

        foreach ($prognoza as $city => $temperature) {
            CityTemperature::create([
                'city' => $city,
                'temperature' => $temperature,
            ]);
        }
    }
}
