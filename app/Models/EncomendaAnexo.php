<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EncomendaAnexo extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'encomenda_id',
        'nome',
        'caminho',
        'mime',
        'tamanho',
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
