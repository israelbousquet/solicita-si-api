<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_retorna_token(): void
    {
        User::factory()->create(['matricula' => '1234567890']);

        $this->postJson('/api/login', ['matricula' => '1234567890', 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_at'])
            ->assertJsonPath('token_type', 'Bearer');
    }

    public function test_login_com_senha_errada(): void
    {
        User::factory()->create(['matricula' => '1234567890']);

        $this->postJson('/api/login', ['matricula' => '1234567890', 'password' => 'errada'])
            ->assertUnauthorized();
    }

    public function test_user_sem_token(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_logout_sem_token(): void
    {
        $this->postJson('/api/logout')->assertUnauthorized();
    }

    public function test_logout_apaga_o_token(): void
    {
        $token = $this->geradorToken(User::factory()->create());

        $this->withToken($token)->postJson('/api/logout')->assertNoContent();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_tipo_pedidos_sem_token(): void
    {
        $this->getJson('/api/tipo-pedidos')->assertUnauthorized();
    }
}
