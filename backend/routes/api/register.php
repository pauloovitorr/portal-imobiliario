<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::controller(RegisteredUserController::class)
    ->prefix('register')
    ->middleware('throttle:api-register')
    ->group(function () {
        Route::post('/', 'store')->name('register.store');
    });
