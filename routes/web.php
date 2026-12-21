<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProducteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleatController;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('/hola', function () {
    return 'Hola, PixelStock!';
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/empleats', [EmpleatController::class, 'index'])->name('empleats.index');
    Route::get('/empleats/departament/{departament}', [EmpleatController::class, 'perDepartament'])
        ->name('empleats.departament');

    Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');
    Route::get('/productes/plataforma/{plataforma}', [ProducteController::class, 'perPlataforma'])
        ->name('productes.plataforma');

    Route::get('/productes/categoria/{categoria:nom}', [ProducteController::class, 'perCategoria'])
        ->name('productes.categoria');

    Route::get('/categories', [CategoriaController::class, 'index'])->name('categories.index');
});
