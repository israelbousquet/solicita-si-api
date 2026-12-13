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
        $user = User::factory()->unverified()->create();
        $token = $this->geradorToken($user);

        $this->withToken($token)->getJson('/api/tipo-pedidos')->assertForbidden();
    }

    public function test_conta_inativa_consegue_fazer_logout(): void
    {
        $user = User::factory()->inactive()->create();
        $token = $this->geradorToken($user);

        $this->withToken($token)->postJson('/api/logout')->assertNoContent();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_conta_inativa_retorna_403(): void
    {
        $user = User::factory()->inactive()->create();

        $this->postJson('/api/login', [
            'matricula' => $user->matricula,
            'password' => 'password',
        ])->assertForbidden();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_email_nao_verificado_retorna_403(): void
    {
        $user = User::factory()->unverified()->create();

        $this->postJson('/api/login', [
            'matricula' => $user->matricula,
            'password' => 'password',
        ])->assertForbidden();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
