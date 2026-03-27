<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $amount = $this->command->getOutput()->ask('How many users do you want to create?', 500);
        $password = $this->command->getOutput()->ask('What password do you want to use for all users?', '12345');
        $fake = Factory::create();


        $this->command->getOutput()->progressStart($amount);

       for($i=0; $i<$amount; $i++){
           User::create([
                'name' => $fake->name(),
                'email' => $fake->email(),
                'password' => Hash::make('password'),
           ]);
           $this->command->getOutput()->progressAdvance();
       }
         $this->command->getOutput()->progressFinish();
    }

    private function command()
    {
    }
}
