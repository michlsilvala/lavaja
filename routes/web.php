<?php

// importa as classes necessárias para definir rotas no Laravel
use Illuminate\Support\Facades\Route;

// define / como a rota inicial que carrega a página Welcome
Route::inertia('/', 'Welcome')->name('home');
// define um grupo de rotas que requer autenticação e verificação de e-mail
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});
// inclui o arquivo de configurações adicionais de rotas
require __DIR__.'/settings.php';
