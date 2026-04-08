<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateUser extends Command
{
    // Ovo je komanda koju pokrećeš u terminalu
    protected $signature = 'user:create';

    // Opis komande
    protected $description = 'Kreira novog korisnika sa emailom, username-om i lozinkom';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Traži podatke od korisnika u konzoli
        $email = $this->ask('Unesi email korisnika');
        $username = $this->ask('Unesi username korisnika');
        $password = $this->secret('Unesi password korisnika'); // tajno, ne prikazuje se dok kucaš

        // Kreira korisnika u bazi
        User::create([
            'name' => $username, // ili 'username' ako koristiš tu kolonu
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        $this->info("Korisnik $username sa email-om $email je uspešno kreiran!");

        return 0;
    }
}
