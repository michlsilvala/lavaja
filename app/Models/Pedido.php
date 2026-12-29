<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    // Define os atributos que podem ser preenchidos em massa (mass assignment) para o modelo Pedido
    protected $fillable = ['nome', 'telefone', 'carro', 'horario'];

    // Define os atributos que devem ser convertidos para tipos específicos ao serem acessados ou salvos no banco de dados
    protected $casts = [
        'horario' => 'datetime',
        'respondido_em' => 'datetime',
    ];
}
