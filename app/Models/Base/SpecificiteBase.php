<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class SpecificiteBase extends Model
{
    protected $table = 'specificite';

    protected $primaryKey = 'idSpecificite';

    public $timestamps = false;

    protected $fillable = [
        'libelle',
    ];

    protected function casts(): array
    {
        return [
            'idSpecificite' => 'integer',
        ];
    }
}
