<?php

namespace Database\Factories;

use App\Models\Pedido;
use App\Models\TipoPedido;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pedido>
 */
class PedidoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titulo' => fake()->text(50),
            'descricao' => fake()->text(),
            'tipo_pedido_id' => TipoPedido::factory(),
            'user_id' => User::factory(),
        ];
    }
}
