<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class ContrainteBase extends Model
{
    protected $table = 'contrainte';

    protected $primaryKey = 'idContrainte';

    public $timestamps = false;

    protected $fillable = [
        'libelle',
        'couleur',
        'afficherSeparement',
    ];

    protected function casts(): array
    {
        return [
            'idContrainte' => 'integer',
            'afficherSeparement' => 'boolean',
        ];
    }
}
