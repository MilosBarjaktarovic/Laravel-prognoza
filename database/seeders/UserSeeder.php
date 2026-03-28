<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $amount = $this->command->ask('How many users do you want to create?', 500);
        $password = $this->command->ask('What password do you want to use for all users?', '12345');

        $faker = Factory::create();

        $this->command->getOutput()->progressStart($amount);

        for ($i = 0; $i < $amount; $i++) {

            $email = $faker->safeEmail();

            // ✅ PROVERA DA LI KORISNIK POSTOJI
            $userExists = User::where('email', $email)->exists();

            if (!$userExists) {
                User::create([
                    'name' => $faker->name(),
                    'email' => $email,
                    'password' => Hash::make($password),
                ]);
            } else {
                $this->command->error("Korisnik sa email-om {$email} već postoji!");
            }

            $this->command->getOutput()->progressAdvance();
        }

        $this->command->getOutput()->progressFinish();
    }
}
