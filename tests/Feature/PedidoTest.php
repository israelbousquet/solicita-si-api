<?php

namespace Tests\Feature;

use App\Models\Pedido;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoTest extends TestCase
{
    // Refresh para utilizar banco de teste, conseguindo recriar a cada execução
    use RefreshDatabase;

    public function test_impede_excluir_tipo_pedido_vinculado_pedido(): void
    {
        $pedido = Pedido::factory()->create();

        $this->expectException(QueryException::class);

        $pedido->tipoPedido->forceDelete();
    }

    // Verifica se o frame deixa instanciar um pedido com usuario
    // Usuario vai vir futuramente somente do token na sessao
    public function test_impede_instancia_usuario_pedido(): void
    {
        $pedido = new Pedido(['titulo' => 'Teste', 'user_id' => 50]);

        $this->assertSame('Teste', $pedido->titulo);
        $this->assertNull($pedido->user_id);
    }
}
