<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Encomenda extends Model
{
    protected $fillable = [
        'codigo',
        'cliente_id',
        'data_encomenda',
        'data_entrega_prevista',
        'estado',
        'total_estimado',
        'observacoes',
    ];

    protected $casts = [
        'data_encomenda' => 'date',
        'data_entrega_prevista' => 'date',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function itens()
    {
        return $this->hasMany(EncomendaItem::class);
    }

    public function estados()
    {
        return $this->hasMany(EncomendaEstado::class);
    }

    public function anexos()
    {
        return $this->hasMany(EncomendaAnexo::class);
    }

    public function producoes()
    {
        return $this->hasMany(Producao::class);
    }

    public function entregas()
    {
        return $this->hasMany(Entrega::class);
    }

    public function faturas()
    {
        return $this->hasMany(Fatura::class);
    }
}
