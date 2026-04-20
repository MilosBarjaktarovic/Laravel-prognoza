<?php

namespace Database\Seeders;

use App\Models\CityTemperature;
use Illuminate\Database\Seeder;

class UserWeatherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Traži unos grada
        $city = $this->command->ask('What city do you want?');
        if (empty($city)) {
            $this->command->error('You must enter a city!');
            return; // prekida seeder
        }
        // Provjerava da li grad već postoji u bazi
        $cityExists = CityTemperature::where('city', $city)->exists();
        if ($cityExists) {
            $this->command->error("The city {$city} already exists in the database!");
            return; // prekida seeder
        }

        // Traži unos temperature
        $temperature = $this->command->ask('What temperature do you want?');
        if (empty($temperature)) {
            $this->command->error('You must enter a temperature!');
            return; // prekida seeder
        }




        // Kreira zapis u bazi
        CityTemperature::create([
            'city' => $city,
            'temperature' => $temperature,
        ]);

        $this->command->info("You have successfully added $city with temperature $temperature to the database.");
    }
}
