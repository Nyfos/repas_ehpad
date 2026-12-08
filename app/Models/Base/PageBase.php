<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class PageBase extends Model
{
    protected $table = 'page';

    protected $primaryKey = 'idPage';

    public $timestamps = false;

    protected $fillable = [
        'chemin',
    ];

    protected function casts(): array
    {
        return [
            'idPage' => 'integer',
        ];
    }
}
