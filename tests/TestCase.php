<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Helper para facilitar criacao de token
     * Aplicado protected para acesso nos testes feature
     */
    protected function geradorToken(User $user): string
    {
        $token = $user->createToken('api')->plainTextToken;

        return $token;
    }

    protected function rotaUser(User $user): string
    {
        $rota = '/api/users/'.$user->id;

        return $rota;
    }
}
