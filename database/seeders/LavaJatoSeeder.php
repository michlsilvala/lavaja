<?php

namespace Database\Seeders;

use App\Models\LavaJato;
use Illuminate\Database\Seeder;

class LavaJatoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nomes e endereços vêm da Tela 1. Coordenadas e WhatsApp são fictícios.
        $lavaJatos = [
            [
                'nome' => 'Lava-Jato Sertão Limpo',
                'endereco' => 'Av. Cleto Campelo, 420 — Centro',
                'latitude' => -7.7790000,
                'longitude' => -39.9400000,
                'whatsapp' => '87900000004',
            ],
            [
                'nome' => 'Lava-Jato São Francisco',
                'endereco' => 'Rua Projetada, 85 — São Francisco',
                'latitude' => -7.7760000,
                'longitude' => -39.9380000,
                'whatsapp' => '87900000001',
            ],
            [
                'nome' => 'Lava-Jato Brilho do Araripe',
                'endereco' => 'Rua Dr. Antônio Coelho, 190 — Centro',
                'latitude' => -7.7780000,
                'longitude' => -39.9410000,
                'whatsapp' => '87900000002',
            ],
            [
                'nome' => 'Lava-Jato Ponto Certo',
                'endereco' => 'Av. Manoel Bezerra, 310 — Alto da Boa Vista',
                'latitude' => -7.7810000,
                'longitude' => -39.9440000,
                'whatsapp' => '87900000003',
            ],
        ];

        foreach ($lavaJatos as $lavaJato) {
            // Procura pelo nome: se já existir, atualiza; se não, cria.
            LavaJato::updateOrCreate(['nome' => $lavaJato['nome']], $lavaJato);
        }
    }
}
