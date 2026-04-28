<?php

use App\Http\Controllers\CityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ForecastController;
use App\Models\CityTemperature;
use Illuminate\Support\Facades\Route;

// 👉 GLAVNA STRANICA (biraj jednu!)
Route::get('/', [ForecastController::class, 'index']);

// 👉 FORECAST
Route::get('/forecast', [ForecastController::class, 'index']);
Route::post('/forecast', [ForecastController::class, 'store']);

// 👉 ako koristiš show
Route::get('/forecast/{city}', [ForecastController::class, 'show'])->name('forecast.show');

// 👉 STARA VEŽBA (ostavi ako ti treba)
Route::get('/prognoza', function () {
    $cities = CityTemperature::all();
    return view('prognoza', compact('cities'));
});

// 👉 DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 👉 AUTH
Route::middleware('auth')->group(function() {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ADMIN CITIES
    Route::get('/admin/cities', [CityController::class, 'index'])->name('cities.index');

    Route::get('/admin/add-city', [CityController::class, 'create'])->name('cities.create');
    Route::post('/admin/add-city', [CityController::class, 'store'])->name('cities.store');

    Route::get('/admin/cities/{id}/edit', [CityController::class,'edit'])->name('cities.edit');
    Route::put('/admin/cities/{id}', [CityController::class,'update'])->name('cities.update');

    Route::delete('/admin/cities/{id}', [CityController::class, 'destroy'])->name('cities.destroy');
});

require __DIR__.'/auth.php';
