<?php

// Essa linha define o namespace do controlador LavaJatoController
// Que é responsável por gerenciar as ações relacionadas ao Lava Jato no sistema

namespace App\Http\Controllers;

// Importa as classes necessárias para o funcionamento do controlador, incluindo o modelo LavaJato e as classes do Inertia.js
use App\Models\LavaJato;
// Importa as classes do Inertia.js necessárias para renderizar respostas no frontend
use Inertia\Inertia;
// Importa a classe Response do Inertia.js para tipagem do retorno do método index
use Inertia\Response;

class LavaJatoController extends Controller
{
    // Método responsável por exibir a lista de Lava Jatos cadastrados no sistema
    // Ele utiliza o Inertia.js para renderizar a view 'lava-jatos/Index' e passa os dados dos Lava Jatos ordenados por nome
    // A view receberá os dados através da variável 'lavaJatos'
    // Esse método é chamado quando o usuário acessa a rota correspondente à listagem de Lava Jatos

    // Retorna a view 'lava-jatos/Index' com a lista de Lava Jatos ordenados por nome
    public function index(): Response
    {
        return Inertia::render('lava-jatos/Lista', [
            'lavaJatos' => LavaJato::with('fotos')->orderBy('nome')->get(['id', 'nome', 'endereco']),
        ]);
    }

    public function show(LavaJato $lavaJato): Response
    {
        // Busca também as fotos, os serviços e os horários desse lava-jato
        $lavaJato->load(['fotos', 'servicos', 'horarios']);

        return Inertia::render('lava-jatos/Detalhes', [
            'lavaJato' => $lavaJato,
        ]);
    }
}
