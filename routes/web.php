<?php

use Illuminate\Support\Facades\Route;

Route::get('/recetas', [RecetaController::class, 'index'])->name('recetas.index');


Route::resource('recetas', App\Http\Controllers\RecetaController::class);