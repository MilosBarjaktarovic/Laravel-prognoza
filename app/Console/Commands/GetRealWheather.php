<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class GetRealWheather extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'weather:get-real';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command is used to synchronize real weather with our application using open API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
     $url = "https://reqres.in/api/users?page=2";
     $response = Http::get($url);
  $jsonResposne = $response->body();
  $jsonResposne = json_decode($jsonResposne, true);
  dd($jsonResposne);
    }
}
