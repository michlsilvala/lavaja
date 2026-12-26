<?php

namespace Database\Seeders;

use App\Models\LavaJato;
use Illuminate\Database\Seeder;

class FotoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nome do lava-jato => caminho da foto, dentro da pasta public
        $fotos = [
            'Lava-Jato Sertão Limpo' => 'fotos/sertao-limpo.jpg',
            'Lava-Jato São Francisco' => 'fotos/sao-francisco.jpg',
            'Lava-Jato Brilho do Araripe' => 'fotos/brilho-do-araripe.jpg',
            'Lava-Jato Ponto Certo' => 'fotos/ponto-certo.jpg',
        ];

        foreach ($fotos as $nome => $caminho) {
            // Procura o lava-jato pelo nome e para com erro se não achar
            $lavaJato = LavaJato::where('nome', $nome)->firstOrFail();

            // Se a foto 1 já existir, atualiza; se não, cria
            $lavaJato->fotos()->updateOrCreate(['ordem' => 1], ['caminho' => $caminho]);
        }
    }
}
