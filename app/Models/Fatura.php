<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fatura extends Model
{
    protected $fillable = [
        'encomenda_id',
        'numero',
        'data_emissao',
        'data_vencimento',
        'total',
        'estado',
    ];

    protected $casts = [
        'data_emissao' => 'date',
        'data_vencimento' => 'date',
    ];

    public function encomenda()
    {
        return $this->belongsTo(Encomenda::class);
    }
}
