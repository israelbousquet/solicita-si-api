<?php

namespace App\Http\Controllers;

use App\Models\TipoPedido;
use Illuminate\Http\JsonResponse;

class TipoPedidoController extends Controller
{
    public function index(): JsonResponse
    {
        $tipos = TipoPedido::query()
            ->orderBy('id')
            ->get(['id', 'descricao', 'prazo']);

        return response()->json($tipos);
    }
}
