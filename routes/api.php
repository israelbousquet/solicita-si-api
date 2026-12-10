<?php

use App\Http\Controllers\TipoPedidoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/tipo-pedidos', [TipoPedidoController::class, 'index']);
