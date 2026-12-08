<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Classe générée automatiquement par db2laravel.
 *
 * Ne pas modifier directement cette classe : elle peut être régénérée.
 */
abstract class ActionBase extends Model
{
    protected $table = 'action';

    protected $primaryKey = 'idAction';

    public $timestamps = false;

    protected $fillable = [
        'nom',
    ];

    protected function casts(): array
    {
        return [
            'idAction' => 'integer',
        ];
    }
}
