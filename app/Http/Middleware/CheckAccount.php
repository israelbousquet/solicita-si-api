<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccount
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Garante apenas usuarios 'ativos' acesso as rotas
        if (! $request->user()->contaAtiva()) {
            return response()->json([
                'message' => 'Conta do usuário inativa ou e-mail não verificado.',
            ], 403);
        }

        return $next($request);
    }
}
