<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::controller(UserController::class)
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('/user', 'index')->name('user.index');
    });


include __DIR__.'/api/auth.php';
include __DIR__.'/api/register.php';
include __DIR__.'/api/infos-usuario.php';
