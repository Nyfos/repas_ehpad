<?php

namespace App\Models;

use App\Models\Base\PersonnelBase;

class Personnel extends PersonnelBase
{
    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'disposer',
            'id',
            'idRole'
        );
    }
}
