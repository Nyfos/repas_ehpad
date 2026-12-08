<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class ChambreBase extends Model
{
    protected $table = 'chambre';

    protected $primaryKey = 'idChambre';

    public $timestamps = false;

    protected $fillable = [
        'numero',
        'numeroLit',
        'libelle',
        'idService',
    ];

    protected function casts(): array
    {
        return [
            'idChambre' => 'integer',
            'numero' => 'integer',
            'numeroLit' => 'string',
            'idService' => 'integer',
        ];
    }

    public function idService(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\Service::class,
            'idService',
            'idService'
        );
    }

    public function resident(): HasOne
    {
        return $this->hasOne(
            \App\Models\Resident::class,
            'idChambre',
            'idChambre'
        );
    }
}
