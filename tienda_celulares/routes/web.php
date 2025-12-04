<?php

use App\Http\Controllers\CelularController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Página pública
Route::get('/', function () {
    return view('welcome');
});

// Rutas protegidas de perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::resource('celulares', \App\Http\Controllers\CelularController::class)
        ->parameters([
            'celulares' => 'celular'
        ]);

    Route::resource('categorias', CategoriaController::class);

});

Route::get('/dashboard', function() {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


require __DIR__.'/auth.php';