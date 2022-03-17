<?php

namespace App\Models;

use App\Models\Construction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $primaryKey = 'identificador';

    /**
     * Get all of the constructions for the Client
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function constructions(): HasMany
    {
        return $this->hasMany(Construction::class, 'cliente_id', 'identificador');
    }
}
