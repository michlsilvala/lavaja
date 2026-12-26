<?php

namespace Database\Seeders;

use App\Models\LavaJato;
use Illuminate\Database\Seeder;

class HorarioFuncionamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lavaJatos = [
            'Lava-Jato Sertão Limpo' => [
                'dias' => [1, 2, 3, 4, 5, 6],
                'turnos' => [['08:00', '18:00']],
            ],
            // Fecha para o almoço, então tem dois turnos por dia
            'Lava-Jato São Francisco' => [
                'dias' => [1, 2, 3, 4, 5],
                'turnos' => [['08:00', '12:00'], ['14:00', '18:00']],
            ],
            // complete com os outros dois
            'Lava-Jato Brilho do Araripe' => [
                'dias' => [1, 2, 3, 4, 5, 6],
                'turnos' => [['07:30', '17:30']],
            ],
            'Lava-Jato Ponto Certo' => [
                'dias' => [0, 2, 3, 4, 5, 6],
                'turnos' => [['08:00', '17:00']],
            ],
        ];

        foreach ($lavaJatos as $nome => $funcionamento) {
            $lavaJato = LavaJato::where('nome', $nome)->firstOrFail();

            foreach ($funcionamento['dias'] as $dia) {
                foreach ($funcionamento['turnos'] as [$abre, $fecha]) {
                    $lavaJato->horarios()->updateOrCreate(
                        ['dia_semana' => $dia, 'abre' => $abre],
                        ['fecha' => $fecha],
                    );
                }
            }
        }
    }
}
