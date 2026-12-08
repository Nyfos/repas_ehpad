<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class ServiceBase extends Model
{
    protected $table = 'service';

    protected $primaryKey = 'idService';

    public $timestamps = false;

    protected $fillable = [
        'nom',
    ];

    protected function casts(): array
    {
        return [
            'idService' => 'integer',
        ];
    }

    public function chambre(): HasMany
    {
        return $this->hasMany(
            \App\Models\Chambre::class,
            'idService',
            'idService'
        );
    }

    public function personnel(): HasMany
    {
        return $this->hasMany(
            \App\Models\Personnel::class,
            'idService',
            'idService'
        );
    }
}
