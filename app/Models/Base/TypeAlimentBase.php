<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class TypeAlimentBase extends Model
{
    protected $table = 'type_aliment';

    protected $primaryKey = 'idTypeAliment';

    public $timestamps = false;

    protected $fillable = [
        'libelle',
        'nbMaxParPers',
    ];

    protected function casts(): array
    {
        return [
            'idTypeAliment' => 'integer',
            'nbMaxParPers' => 'integer',
        ];
    }

    public function aliment(): HasMany
    {
        return $this->hasMany(
            \App\Models\Aliment::class,
            'idTypeAliment',
            'idTypeAliment'
        );
    }
}
