<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class ResidentBase extends Model
{
    protected $table = 'resident';

    protected $primaryKey = 'idResident';

    public $timestamps = false;

    protected $fillable = [
        'noSecuriteSociale',
        'nom',
        'prenom',
        'dateNaissance',
        'dateDeces',
        'idCivilite',
        'idChambre',
    ];

    protected function casts(): array
    {
        return [
            'idResident' => 'integer',
            'dateNaissance' => 'date',
            'dateDeces' => 'date',
            'idCivilite' => 'integer',
            'idChambre' => 'integer',
        ];
    }

    public function idCivilite(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\Civilite::class,
            'idCivilite',
            'idCivilite'
        );
    }

    public function idChambre(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\Chambre::class,
            'idChambre',
            'idChambre'
        );
    }

    public function consommation(): HasMany
    {
        return $this->hasMany(
            \App\Models\Consommation::class,
            'idResident',
            'idResident'
        );
    }
}
