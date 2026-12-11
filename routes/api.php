<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TipoPedidoController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Fora de proteção sanctum para fins de teste

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/tipo-pedidos', [TipoPedidoController::class, 'index']);
});
