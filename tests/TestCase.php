<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use App\Models\User;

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
}
