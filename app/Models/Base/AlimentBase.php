<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class AlimentBase extends Model
{
    protected $table = 'aliment';

    protected $primaryKey = 'idAliment';

    public $timestamps = false;

    protected $fillable = [
        'nom',
        'besoinRecipient',
        'cheminImage',
        'idTypeAliment',
    ];

    protected function casts(): array
    {
        return [
            'idAliment' => 'integer',
            'besoinRecipient' => 'boolean',
            'idTypeAliment' => 'integer',
        ];
    }

    public function idTypeAliment(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\TypeAliment::class,
            'idTypeAliment',
            'idTypeAliment'
        );
    }

    public function consommation(): HasMany
    {
        return $this->hasMany(
            \App\Models\Consommation::class,
            'idAliment',
            'idAliment'
        );
    }
}
