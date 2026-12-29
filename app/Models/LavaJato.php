<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LavaJato extends Model
{
    // essa função define o relacionamento de um LavaJato com suas fotos, indicando que um LavaJato pode ter muitas fotos.
    // Um lava-jato pode ter muitas fotos
    /** @return HasMany<Foto, $this> */
    public function fotos(): HasMany
    {
        return $this->hasMany(Foto::class)->orderBy('ordem');
    }

    // Um lava-jato oferece vários serviços
    /** @return HasMany<Servico, $this> */
    public function servicos(): HasMany
    {
        return $this->hasMany(Servico::class);
    }

    // Um lava-jato tem vários horários de funcionamento
    /** @return HasMany<HorarioFuncionamento, $this> */
    public function horarios(): HasMany
    {
        return $this->hasMany(HorarioFuncionamento::class)->orderBy('dia_semana')->orderBy('abre');
    }

    // Um lava-jato recebe vários pedidos
    /** @return HasMany<Pedido, $this> */
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }
}
