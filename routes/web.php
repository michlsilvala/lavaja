<?php

// importa as classes necessárias para definir rotas no Laravel
use App\Http\Controllers\LavaJatoController;
// define a rota para listar os Lava Jatos cadastrados no sistema
use App\Http\Controllers\PedidoController;
use Illuminate\Support\Facades\Route;

// define a rota inicial que exibe a lista de Lava Jatos cadastrados no sistema
Route::get('/', [LavaJatoController::class, 'index'])->name('home');

// define a rota para exibir os detalhes de um Lava Jato específico, identificado pelo seu ID na URL
Route::get('/lava-jatos/{lavaJato}', [LavaJatoController::class, 'show'])->name('lava-jatos.show');

// mostra o formulário de pedido de horário
Route::get('/lava-jatos/{lavaJato}/pedir-horario', [PedidoController::class, 'create'])->name('pedidos.create');

// recebe o formulário de pedido de horário
Route::post('/lava-jatos/{lavaJato}/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');

// define um grupo de rotas que requer autenticação e verificação de e-mail
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

// inclui o arquivo de configurações adicionais de rotas
require __DIR__.'/settings.php';
