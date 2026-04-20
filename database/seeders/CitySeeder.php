<?php

namespace Database\Seeders;

use App\Models\City;
use Faker\Factory;
use Illuminate\Database\Seeder;

// <-- ovde veliko A u App

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void

    {
        $faker= Factory::create();


        for($i = 1; $i <= 100; $i++) {

            City::create([
                'name' => $faker->city(),

            ]);
        }
    }
}
