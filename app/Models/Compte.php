<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Builder;
class Compte extends Model
{
    use HasFactory;

         use HasFactory, HasUuids;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'comptes';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';


       protected $casts = [
        'dateCreation' => 'datetime',
        'derniereModification' => 'datetime',
        'version' => 'integer',
    ];

    protected $hidden=[
         'dateCreation',
        'derniereModification',
    ];

     const CREATED_AT = 'dateCreation';
    const UPDATED_AT = 'derniereModification';

       protected static function generateNumeroCompte(): string
    {
        do {
            // Format: CPXXXXXXXXXX (CP + 10 chiffres aléatoires)
            $numero = 'CP' . str_pad(mt_rand(0, 9999999999), 10, '0', STR_PAD_LEFT);
        } while (self::where('numeroCompte', $numero)->exists());

        return $numero;
    }

}
