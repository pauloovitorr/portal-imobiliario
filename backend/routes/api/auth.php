<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::controller(VerifyEmailController::class)
    ->group(function () {
        Route::get('/email/verify/{id}/{hash}', 'verifyEmail')
            ->name('email.verify')
            ->middleware(['signed', 'throttle:6,1']);

        Route::get('/email/verify/{hash}', 'verifyEmailnotice')
            ->name('email.verification.notice')
            ->middleware(['throttle:6,1']);


    });
