<?php

namespace App\Http\Controllers;

use App\Models\LavaJato;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
// Ferramentas do Inertia para montar respostas das páginas.
use Inertia\Inertia;
use Inertia\Response;

// Controller responsável por receber pedidos de lavagem de carros.
class PedidoController extends Controller
{
    // Mostra o formulário com os horários que ainda dá para pedir hoje
    public function create(LavaJato $lavaJato): Response
    {
        $horarios = [];
        $turnos = $lavaJato->horarios()->where('dia_semana', now()->dayOfWeek)->get();

        foreach ($turnos as $turno) {
            $hora = today()->setTimeFromTimeString($turno->abre);
            $fecha = today()->setTimeFromTimeString($turno->fecha);

            // Anda de 30 em 30 minutos, de quando abre até fechar
            while ($hora->lt($fecha)) {
                if ($hora->gte(now()->addHour())) {
                    $horarios[] = $hora->format('H:i');
                }

                $hora = $hora->addMinutes(30);
            }
        }

        return Inertia::render('lava-jatos/PedirHorario', [
            'lavaJato' => $lavaJato->only('id', 'nome'),
            'horarios' => $horarios,
        ]);
    }

    // Recebe o formulário, confere as regras e salva o pedido
    public function store(Request $request, LavaJato $lavaJato): RedirectResponse
    {

        // 1. Confere se os campos vieram certos
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'telefone' => ['required', 'string', 'max:20', 'regex:/^(\D*\d){10,11}\D*$/'],
            'carro' => ['required', 'string', 'max:255'],
            'horario' => ['required', 'date_format:H:i'],
        ], [
            'required' => 'Preencha este campo.',
            'max' => 'O texto está muito longo.',
            'telefone.regex' => 'Informe o WhatsApp com DDD.',
            'horario.date_format' => 'Escolha um horário válido.',
        ]);

        // 2. O morador manda só a hora, e o sistema completa com o dia de hoje
        $horario = today()->setTimeFromTimeString($dados['horario']);

        // 3. Pelo menos 1 hora de antecedência (também barra horário que já passou)
        if ($horario->lt(now()->addHour())) {
            throw ValidationException::withMessages([
                'horario' => 'Escolha um horário com pelo menos 1 hora de antecedência.',
            ]);
        }

        // 4. Dentro do funcionamento de hoje
        $aberto = $lavaJato->horarios()
            ->where('dia_semana', $horario->dayOfWeek)
            ->where('abre', '<=', $horario->format('H:i:s'))
            ->where('fecha', '>', $horario->format('H:i:s'))
            ->exists();

        if (! $aberto) {
            throw ValidationException::withMessages([
                'horario' => 'O lava-jato não funciona nesse horário.',
            ]);
        }

        // 5. Salva. O telefone fica só com os números
        $lavaJato->pedidos()->create([
            'nome' => $dados['nome'],
            'telefone' => preg_replace('/\D/', '', $dados['telefone']),
            'carro' => $dados['carro'],
            'horario' => $horario,
        ]);

        // 6. Redireciona de volta com uma mensagem de sucesso
        return back();
    }
}
