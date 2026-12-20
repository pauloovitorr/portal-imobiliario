<?php

use App\Http\Controllers\AnunciantePerfilController;
use Illuminate\Support\Facades\Route;

Route::controller(AnunciantePerfilController::class)
    ->prefix('perfil')
    ->middleware(['auth:sanctum', 'throttle:5,1'])
    ->group(function () {
        Route::post('/', 'store')->name('perfil.store');
        Route::get('/', 'show')->name('perfil.show');
    });
