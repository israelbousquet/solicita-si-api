<?php

namespace Database\Seeders;

use App\Models\TipoPedido;
use Illuminate\Database\Seeder;

class TipoPedidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TipoPedido::create([
            'descricao' => 'DECLARAÇÃO DE PROVÁVEL FORMANDO',
            'prazo' => 5,
        ]);
        TipoPedido::create([
            'descricao' => 'DECLARAÇÃO DE MATRÍCULA (REGULARIDADE)',
            'prazo' => 5,
        ]);
        TipoPedido::create([
            'descricao' => 'DECLARAÇÃO DE MATRÍCULA PARA MANUTENÇÃO DE ESTÁGIO',
            'prazo' => 5,
        ]);
        TipoPedido::create([
            'descricao' => 'DECLARAÇÃO DE PERÍODO ATUAL',
            'prazo' => 5,
        ]);
        TipoPedido::create([
            'descricao' => 'DECLARAÇÃO DE PERÍODO ATUAL E PREVISÃO DE CONCLUSÃO DE CURSO',
            'prazo' => 5,
        ]);
        TipoPedido::create([
            'descricao' => 'DECLARAÇÃO DE CONCLUSÃO DE CURSO',
            'prazo' => 5,
        ]);
        TipoPedido::create([
            'descricao' => 'DECLARAÇÃO DE CONCLUSÃO DE CURSO (INSCRIÇÃO NO MESTRADO)',
            'prazo' => 5,
        ]);
    }
}
