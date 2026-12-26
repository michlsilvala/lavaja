<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LavaJato extends Model
{
    // essa função define o relacionamento de um LavaJato com suas fotos, indicando que um LavaJato pode ter muitas fotos.
    /** @return HasMany<Foto, $this> */
    public function fotos(): HasMany
    {
        return $this->hasMany(Foto::class);

        
    }


}
