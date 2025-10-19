<?php

use App\Http\Controllers\AlquilerController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BicicletaController;
use App\Http\Controllers\ProfileController;
use App\Models\Bicicleta;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/alquiler/index',[AlquilerController::class, 'index'])->name('alquiler.index');
    Route::get('/alquiler/created', [AlquilerController::class, 'create'])->name('alquiler.created');
});



//ADMIN

Route::middleware(['auth', 'rol2'])->group( function() {
    Route::get('/bicicleta',[BicicletaController::class, 'index'])->name('bicicletas.index');
    Route::get('/bicicleta/create', [BicicletaController::class, 'create'])->name('bicicletas.create');
    Route::post('/bicicleta/store', [BicicletaController::class, 'store'])->name('bicicletas.store');
    Route::delete('/bicicletas/{bicicleta}', [BicicletaController::class, 'destroy'])->name('bicicletas.destroy');
    Route::put('/bicicletas/{bicicleta}', [BicicletaController::class, 'update'])->name('bicicletas.update');
    Route::get('/bicicletas/{bicicleta}/edit', [BicicletaController::class, 'edit'])->name('bicicletas.edit');
});



require __DIR__.'/auth.php';
