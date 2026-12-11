<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'matricula' => ['required', 'string', 'max:10'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('matricula', $dados['matricula'])->first();

        if (! $user || ! Hash::check($dados['password'], $user->password)) {
            return response()->json([
                'message' => 'Matrícula ou senha inválidas.',
            ], 401);
        }

        if (! $user()->contaAtiva()) {
            return response()->json([
                'message' => 'Conta do usuário inativa ou e-mail não verificado.',
            ], 403);
        }

        $token = $user->createToken('api', ['*'], now()->addMinutes(60));

        return response()->json([
            'access_token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $token->accessToken->expires_at,
        ]);
    }

    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    public function user(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->only(['id', 'name', 'matricula', 'email'])
        );
    }
}
