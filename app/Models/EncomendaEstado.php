<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EncomendaEstado extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'encomenda_id',
        'estado',
        'observacoes',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function encomenda()
    {
        return $this->belongsTo(Encomenda::class);
    }
}
