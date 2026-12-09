<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::controller(VerifyEmailController::class)
    ->group(function () {
        Route::get('/email/verify/{id}/{hash}', 'verifyEmail')
            ->name('email.verify')
            ->middleware(['signed', 'throttle:5,1']);

        Route::get('/email/verify/{hash}', 'verifyEmailnotice')
            ->name('email.verification.notice')
            ->middleware(['throttle:5,1']);
    });

Route::controller(LoginController::class)
    ->group(function () {
        Route::post('/login', 'login')
            ->middleware('throttle:login')
            ->name('login');

        Route::post('/logout', 'logout')
            ->middleware(['auth:sanctum', 'throttle:logout'])
            ->name('logout');

        Route::post('/redefinir-senha', 'redefinirSenha')
            ->middleware('throttle:5,1')
            ->name('redefinir-senha');
    });
