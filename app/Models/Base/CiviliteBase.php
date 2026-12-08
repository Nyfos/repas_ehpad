<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class CiviliteBase extends Model
{
    protected $table = 'civilite';

    protected $primaryKey = 'idCivilite';

    public $timestamps = false;

    protected $fillable = [
        'abbreviation',
        'libelle',
    ];

    protected function casts(): array
    {
        return [
            'idCivilite' => 'integer',
        ];
    }

    public function resident(): HasMany
    {
        return $this->hasMany(
            \App\Models\Resident::class,
            'idCivilite',
            'idCivilite'
        );
    }
}
