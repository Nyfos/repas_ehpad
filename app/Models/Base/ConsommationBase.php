<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class ConsommationBase extends Model
{
    protected $table = 'consommation';

    // ATTENTION : clé primaire composite détectée : idAliment, idResident

    // Eloquent ne gère pas nativement les clés primaires composites.

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'idAliment',
        'idResident',
        'quantite',
        'commentaire',
        'idRecipient',
    ];

    protected function casts(): array
    {
        return [
            'idAliment' => 'integer',
            'idResident' => 'integer',
            'quantite' => 'decimal:2',
            'idRecipient' => 'integer',
        ];
    }

    public function idAliment(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\Aliment::class,
            'idAliment',
            'idAliment'
        );
    }

    public function idResident(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\Resident::class,
            'idResident',
            'idResident'
        );
    }

    public function idRecipient(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\Recipient::class,
            'idRecipient',
            'idRecipient'
        );
    }
}
