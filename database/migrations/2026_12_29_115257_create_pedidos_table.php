<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lava_jato_id')->constrained('lava_jatos')->cascadeOnDelete();
            $table->string('nome');
            $table->string('telefone');
            $table->string('carro');
            $table->dateTime('horario');
            $table->string('situacao')->default('pendente');
            $table->foreignId('respondido_por')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('respondido_em')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
