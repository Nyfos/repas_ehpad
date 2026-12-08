<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class RecipientBase extends Model
{
    protected $table = 'recipient';

    protected $primaryKey = 'idRecipient';

    public $timestamps = false;

    protected $fillable = [
        'nom',
    ];

    protected function casts(): array
    {
        return [
            'idRecipient' => 'integer',
        ];
    }

    public function consommation(): HasMany
    {
        return $this->hasMany(
            \App\Models\Consommation::class,
            'idRecipient',
            'idRecipient'
        );
    }
}
