<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Define a função 'up' que cria a tabela 'lava_jatos' no banco de dados
    public function up(): void
    {
        // Cria a tabela 'lava_jatos' com os campos 'id', 'nome' e 'endereco'
        Schema::create('lava_jatos', function (Blueprint $table) {
            // Adiciona os campos 'nome' e 'endereco' à tabela
            $table->id();
            $table->string('nome');
            $table->string('endereco');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('whatsapp');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    // Define a função 'down' que remove a tabela 'lava_jatos' do banco de dados
    public function down(): void
    {
        // Remove a tabela 'lava_jatos' caso ela exista no banco de dados
        Schema::dropIfExists('lava_jatos');
    }
};
