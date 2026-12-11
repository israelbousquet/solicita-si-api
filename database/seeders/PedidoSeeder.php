<?php

namespace Database\Seeders;

use App\Models\Pedido;
use App\Models\TipoPedido;
use App\Models\User;
use Illuminate\Database\Seeder;

class PedidoSeeder extends Seeder
{
    /**
     * Utiliza o recycle para evitar a criação de novos registros em
     * TipoPedido e User, apenas reaproveitando os já existentes.
     */
    public function run(): void
    {
        Pedido::factory()
            ->count(10)
            ->recycle(TipoPedido::all())
            ->recycle(User::all())
            ->create();
    }
}
