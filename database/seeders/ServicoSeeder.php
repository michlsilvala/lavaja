<?php

// essa linha indica que este arquivo pertence ao namespace Database\Seeders

namespace Database\Seeders;

// Seeder responsável por popular os serviços de cada Lava Jato no banco de dados
// essa linha indica que este arquivo pertence ao namespace Database\Seeders e define a classe ServicoSeeder
use App\Models\LavaJato;
use Illuminate\Database\Seeder;

class ServicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // define os serviços e preços para cada Lava Jato
        $lavaJatos = [
            'Lava-Jato Sertão Limpo' => [
                'Ducha rápida' => 25,
                'Lavagem simples' => 40,
                'Lavagem completa' => 60,
                'Completa + higienização' => 90,
            ],
            // complete com os outros três, com os preços que quiser
            'Lava-Jato São Francisco' => [
                'Ducha rápida' => 20,
                'Lavagem simples' => 35,
                'Lavagem completa' => 55,
            ],
            'Lava-Jato Brilho do Araripe' => [
                'Lavagem simples' => 45,
                'Lavagem completa' => 70,
                'Polimento' => 150,
            ],
            'Lava-Jato Ponto Certo' => [
                'Ducha rápida' => 25,
                'Lavagem completa' => 65,
            ],
        ];
        // percorre cada Lava Jato e atualiza ou cria os serviços correspondentes no banco de dados
        foreach ($lavaJatos as $nome => $servicos) {
            $lavaJato = LavaJato::where('nome', $nome)->firstOrFail();

            foreach ($servicos as $servico => $preco) {
                $lavaJato->servicos()->updateOrCreate(['nome' => $servico], ['preco' => $preco]);
            }
        }
    }
}
