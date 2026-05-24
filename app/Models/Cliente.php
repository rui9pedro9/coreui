<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nome',
        'nif',
        'email',
        'telefone',
        'morada',
        'cidade',
        'pais',
    ];

    public function encomendas()
    {
        return $this->hasMany(Encomenda::class);
    }
}
