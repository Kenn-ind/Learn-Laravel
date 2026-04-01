<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect halaman utama ke kucing sebagai default
Route::get('/', function () {
    return redirect()->route('animals.cat');
});

// Routes untuk setiap halaman hewan
Route::get('/kucing', [AnimalController::class, 'cat'])->name('animals.cat');
Route::get('/anjing', [AnimalController::class, 'dog'])->name('animals.dog');
Route::get('/burung', [AnimalController::class, 'bird'])->name('animals.bird');
