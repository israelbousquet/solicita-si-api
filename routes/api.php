<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TipoPedidoController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

/**
 * Sempre aplicar o sanctum primeiro, pois o middleware depende disso
 */
Route::middleware(['auth:sanctum', 'check.account'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/tipo-pedidos', [TipoPedidoController::class, 'index']);
});
