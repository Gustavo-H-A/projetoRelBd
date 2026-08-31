<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projeto extends Model
{
    protected $fillable = ['nome', 
    'descricao', 
    'secretaria_id',
    'data_inicio',
    'data_fim',
    'descricao',
    'orcamento',  
    ];


    public function secretaria()
    {
        return $this->belongsTo(Secretaria::class);
    }

    public function bairros()
    {
        return $this->belongsToMany(Bairro::class, 'bairro_projeto');
    }
}
