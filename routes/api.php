<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TipoPedidoController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckAccount;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

/**
 * Sempre aplicar o sanctum primeiro, pois o middleware depende disso
 */
Route::middleware(['auth:sanctum', CheckAccount::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->withoutMiddleware(CheckAccount::class);
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/tipo-pedidos', [TipoPedidoController::class, 'index']);
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::put('/users/{user}', [UserController::class, 'update']);
});
