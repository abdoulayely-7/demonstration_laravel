<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory,HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $table = 'clients';

    protected $fillable = [
        'nom',
        'telephone'
    ];

//    public function comptes(): HasMany
//    {
//        return $this->hasMany(Compte::class, 'client_id', 'id');
//    }

}
