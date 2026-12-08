<?php

namespace App\Models;

use App\Models\Base\ContrainteBase;

class Contrainte extends ContrainteBase
{
    public function residents()
    {
        return $this->belongsToMany(
            Resident::class,
            'concerner',
            'idContrainte',
            'idResident'
        );
    }
}
