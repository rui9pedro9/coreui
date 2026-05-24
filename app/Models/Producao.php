<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producao extends Model
{
    protected $table = 'producoes';

    protected $fillable = [
        'encomenda_id',
        'referencia',
        'estado',
        'data_inicio',
        'data_fim_prevista',
        'data_fim_real',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim_prevista' => 'date',
        'data_fim_real' => 'date',
    ];

    public function encomenda()
    {
        return $this->belongsTo(Encomenda::class);
    }
}
