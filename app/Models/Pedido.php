<?php

// Essa linha vai definir o namespace do modelo Pedido, que é usado para organizar e agrupar as classes relacionadas ao modelo dentro da aplicação.

namespace App\Models;

// Essa linha vai importar a classe Model do Eloquent, que é a base para todos os modelos do Laravel e fornece funcionalidades para interagir com o banco de dados.
use Illuminate\Database\Eloquent\Model;

// Essa linha vai definir a classe Pedido, que estende a classe Model do Eloquent. Isso significa que a classe Pedido herda todas as funcionalidades do Eloquent, permitindo que ela interaja com o banco de dados e represente a tabela correspondente no banco de dados.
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
