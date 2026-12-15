<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_pode_ver_propria_conta_com_dados_validos(): void
    {
        $user = User::factory()->create();
        $token = $this->geradorToken($user);

        $this->withToken($token)->getJson($this->rotaUser($user))
            ->assertOk()
            ->assertExactJson(
                ['id' => $user->id, 'name' => $user->name, 'matricula' => $user->matricula, 'email' => $user->email],
            );
    }

    public function test_usuario_nao_consegue_ver_outra_conta(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $tokenUser1 = $this->geradorToken($user1);
        $rotaAcessoInvalido = $this->rotaUser($user2);

        $this->withToken($tokenUser1)->getJson($rotaAcessoInvalido)->assertForbidden();
    }

    public function test_usuario_nao_consegue_editar_outra_conta(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $tokenUser1 = $this->geradorToken($user1);
        $rotaAcessoInvalido = $this->rotaUser($user2);

        $data = [
            'name' => 'Roberto Carlos',
        ];

        $this->withToken($tokenUser1)->putJson($rotaAcessoInvalido, $data)->assertForbidden();
        $this->assertDatabaseHas('users', [
            'id' => $user2->id,
            'name' => $user2->name,
        ]);
    }

    public function test_usuario_nao_atualiza_email(): void
    {
        $user = User::factory()->create();

        $token = $this->geradorToken($user);
        $rota = $this->rotaUser($user);

        $newName = str_repeat('a', 45);
        $emailInvalido = 'emailInvalido@gmail.com';

        $data = [
            'name' => $newName,
            'email' => $emailInvalido,
        ];

        $this->withToken($token)->putJson($rota, $data)->assertOk();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $newName,
            'email' => $user->email,
        ]);
    }

    public function test_usuario_nao_atualiza_is_admin(): void
    {
        $user = User::factory()->not_admin()->create();

        $token = $this->geradorToken($user);
        $rota = $this->rotaUser($user);

        $newName = str_repeat('a', 45);

        $data = [
            'name' => $newName,
            'is_admin' => true,
        ];

        $this->withToken($token)->putJson($rota, $data)->assertOk();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $newName,
            'is_admin' => $user->is_admin,
        ]);
    }

    public function test_usuario_nao_atualiza_matricula(): void
    {
        $user = User::factory()->not_admin()->create();

        $token = $this->geradorToken($user);
        $rota = $this->rotaUser($user);

        $newName = str_repeat('a', 45);
        $newMatricula = str_repeat('a', 10);

        $data = [
            'name' => $newName,
            'matricula' => $newMatricula,
        ];

        $this->withToken($token)->putJson($rota, $data)->assertOk();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $newName,
            'matricula' => $user->matricula,
        ]);
    }

    public function test_usuario_com_name_acima_de_45_caracteres_nao_atualiza(): void
    {
        $user = User::factory()->create();

        $token = $this->geradorToken($user);
        $rota = $this->rotaUser($user);

        $data = [
            'name' => str_repeat('a', 46),
        ];

        $this->withToken($token)->putJson($rota, $data)->assertUnprocessable();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $user->name,
        ]);
    }

    public function test_usuario_com_45_caracteres_atualiza(): void
    {
        $user = User::factory()->create();

        $token = $this->geradorToken($user);
        $rota = $this->rotaUser($user);

        $newName = str_repeat('a', 45);

        $data = [
            'name' => $newName,
        ];

        $this->withToken($token)->putJson($rota, $data)->assertOk();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $newName,
        ]);
    }
}
