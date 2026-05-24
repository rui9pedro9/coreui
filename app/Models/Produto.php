<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
        'nome',
        'sku',
        'categoria',
        'cor',
        'largura_cm',
        'gramagem_gsm',
        'preco_unitario',
    ];

    public function itens()
    {
        return $this->hasMany(EncomendaItem::class);
    }
}
