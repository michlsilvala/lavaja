<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(LavaJatoSeeder::class);
        $this->call(FotoSeeder::class);
        // essa linha chama o seeder de serviços do lava jato
        // garantindo que os serviços estejam cadastrados antes de popular os horários de funcionamento
        // chama o seeder de serviços do lava jato
        $this->call(ServicoSeeder::class);
        $this->call(HorarioFuncionamentoSeeder::class);

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
