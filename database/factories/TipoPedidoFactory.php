<?php

namespace Database\Factories;

use App\Models\TipoPedido;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoPedido>
 */
class TipoPedidoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'descricao' => fake()->text(100),
            'prazo' => random_int(1, 100),
        ];
    }
}
