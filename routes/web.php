<?php

use App\Http\Controllers\CityController;
use App\Http\Controllers\ProfileController;
use App\Models\CityTemperature;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ForecastController;

// Home page
Route::get('/', function () {
    return view('welcome');
});


Route::get('/forecast', [ForecastController::class, 'index']);
Route::post('/forecast', [ForecastController::class, 'store']);

Route::get('/forecast', [ForecastController::class, 'index']);
Route::get('/forecast/{city}', [ForecastController::class, 'show'])->name('forecast.show');

Route::get('/', [ForecastController::class, 'index']);

// Prognoza prikaz svih gradova (nije admin)
Route::get('/prognoza', function () {
    $cities = CityTemperature::all();

    return view('prognoza', compact('cities'));
});

// Dashboard (za prijavljene korisnike)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Auth protected rute
Route::middleware('auth')->group(function() {

    // Profile rute
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD rute za gradove
    Route::get('/admin/cities', [CityController::class, 'index'])->name('cities.index');

    // Dodavanje grada
    Route::get('/admin/add-city', [CityController::class, 'create'])->name('cities.create');
    Route::post('/admin/add-city', [CityController::class, 'store'])->name('cities.store');

    // Editovanje grada
    Route::get('/admin/cities/{id}/edit', [CityController::class,'edit'])->name('cities.edit');
    Route::put('/admin/cities/{id}', [CityController::class,'update'])->name('cities.update');

    // Brisanje grada
    Route::delete('/admin/cities/{id}', [CityController::class, 'destroy'])->name('cities.destroy');
});

require __DIR__.'/auth.php';
