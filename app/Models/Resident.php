<?php

namespace App\Models;

use App\Models\Base\ResidentBase;

class Resident extends ResidentBase
{
    public function contraintes()
    {
        return $this->belongsToMany(
            Contrainte::class,
            'concerner',
            'idResident',
            'idContrainte'
        );
    }
}
