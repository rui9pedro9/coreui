<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EncomendaItem extends Model
{
    protected $fillable = [
        'encomenda_id',
        'produto_id',
        'quantidade',
        'unidade',
        'preco_unitario',
    ];

    public function encomenda()
    {
        return $this->belongsTo(Encomenda::class);
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
}
