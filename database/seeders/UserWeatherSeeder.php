<?php

namespace Database\Seeders;

use App\Models\CityTemperature;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserWeatherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $city = $this->command->getOutput()->ask('what city do you want?');
       if($city === null ){
           $this->command->error('you must enter a city');

       }

       $temperature = $this->command->ask('what temperature do you want?');

       if($temperature === null){
              $this->command->error('you must enter a temperature');
       }
       CityTemperature::create([
           'city' => $city,
           'temperature' => $temperature,
       ]);

       $this->command->info("you have successfully added $city with temperature of $temperature   to the database");
    }

}
