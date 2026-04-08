<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City; // <-- ovde veliko A u App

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
