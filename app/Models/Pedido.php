<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Hidden('deleted_at', 'user_id')]
#[Fillable('titulo', 'descricao', 'tipo_pedido_id')]
#[Table('pedidos')]
class Pedido extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'prazo_final' => 'datetime',
            'data_finalizado' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tipoPedido(): BelongsTo
    {
        return $this->belongsTo(TipoPedido::class);
    }
}
