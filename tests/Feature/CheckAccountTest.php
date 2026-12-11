<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Tests\TestCase;

class CheckAccountTest extends TestCase
{

    use RefreshDatabase;

    public function test_get_tipo_pedido_inativo(): void
    {
        $userInvalido = User::factory()->inactive()->create();

        $token = $this->geradorToken($userInvalido);
        $this->withToken($token)->getJson('/api/tipo-pedidos')->assertForbidden();
    }

    public function test_get_tipo_pedido_email_nao_verificado(): void
    {
        $userInvalido = User::factory()->unverified()->create();

        $token = $this->geradorToken($userInvalido);
        $this->withToken($token)->getJson('/api/tipo-pedidos')->assertForbidden();
    }
}
