<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrega extends Model
{
    protected $fillable = [
        'encomenda_id',
        'transportadora',
        'tracking',
        'estado',
        'data_envio',
        'data_entrega_prevista',
        'data_entrega',
    ];

    protected $casts = [
        'data_envio' => 'date',
        'data_entrega_prevista' => 'date',
        'data_entrega' => 'date',
    ];

    public function encomenda()
    {
        return $this->belongsTo(Encomenda::class);
    }
}
