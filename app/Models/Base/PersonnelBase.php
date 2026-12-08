<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class PersonnelBase extends Model
{
    protected $table = 'personnel';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'id',
        'noSecuriteSociale',
        'nom',
        'prenom',
        'dateNaissance',
        'idGenre',
        'idService',
    ];

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'dateNaissance' => 'date',
            'idGenre' => 'integer',
            'idService' => 'integer',
        ];
    }

    public function id(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\User::class,
            'id',
            'id'
        );
    }

    public function idGenre(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\Genre::class,
            'idGenre',
            'idGenre'
        );
    }

    public function idService(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\Service::class,
            'idService',
            'idService'
        );
    }
}
