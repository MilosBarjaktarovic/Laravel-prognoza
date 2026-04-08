<?php

namespace Database\Factories;

use App\Models\Forecast;
use Illuminate\Database\Eloquent\Factories\Factory;

class ForecastFactory extends Factory
{
    protected $model = Forecast::class;

    public function definition(): array
    {
        return [
            'city_id' => \App\Models\City::factory(), // Kreira novi grad i koristi njegov ID
            'temperature' => $this->faker->numberBetween(-10, 40), // Nasumična temperatura između -10 i 40
            'date' => $this->faker->dateTimeBetween('-1 year', 'now') // Nasumičan datum u poslednjih godinu dana

        ];
    }
}
