<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class GenreBase extends Model
{
    protected $table = 'genre';

    protected $primaryKey = 'idGenre';

    public $timestamps = false;

    protected $fillable = [
        'libelle',
    ];

    protected function casts(): array
    {
        return [
            'idGenre' => 'integer',
        ];
    }

    public function personnel(): HasMany
    {
        return $this->hasMany(
            \App\Models\Personnel::class,
            'idGenre',
            'idGenre'
        );
    }
}
