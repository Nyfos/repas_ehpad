<?php

namespace App\Models;

use App\Models\Base\RoleBase;

class Role extends RoleBase
{
    public function personnels()
    {
        return $this->belongsToMany(
            Personnel::class,
            'disposer',
            'idRole',
            'id'
        );
    }

    public function actions()
    {
        return $this->belongsToMany(
            Action::class,
            'permettre',
            'idRole',
            'idAction'
        );
    }
}
