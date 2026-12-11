<?php

namespace Tests\Feature;

use App\Models\TipoPedido;
use App\Models\User;
use Database\Seeders\TipoPedidoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TipoPedidoTest extends TestCase
{
    // Refresh para utilizar banco de teste, conseguindo recriar a cada execução
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Testa como usuario logado
        Sanctum::actingAs(User::factory()->create());
    }

    // Apenas testa retorno do get padrao, para garantir contrato da api
    public function test_lista_campos_regulares(): void
    {
        $tipoPedido1 = TipoPedido::factory()->create();
        $tipoPedido2 = TipoPedido::factory()->create();

        $response = $this->getJson('/api/tipo-pedidos');

        $response->assertOk()->assertExactJson([
            ['id' => $tipoPedido1->id, 'descricao' => $tipoPedido1->descricao, 'prazo' => $tipoPedido1->prazo],
            ['id' => $tipoPedido2->id, 'descricao' => $tipoPedido2->descricao, 'prazo' => $tipoPedido2->prazo],
        ]);
    }

    public function test_nao_lista_tipo_excluido(): void
    {
        $tipoPedidoAtivo = TipoPedido::factory()->create();
        $tipoPedidoExcluido = TipoPedido::factory()->create();
        $tipoPedidoExcluido->delete();

        $this->getJson('/api/tipo-pedidos')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonMissing(['id' => $tipoPedidoExcluido->id]);
    }

    // Valida criação dos 7 tipos de pedido
    public function test_efetividade_seed_quantidade(): void
    {
        $this->seed(TipoPedidoSeeder::class);
        $this->assertDatabaseCount('tipo_pedidos', 7);
    }

    public function test_lista_vazia(): void
    {
        $this->getJson('api/tipo-pedidos')
            ->assertOk()
            ->assertExactJson([]);
    }
}
