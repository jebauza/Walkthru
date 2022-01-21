<?php

namespace App\Models;

use App\Models\Parte;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Construction extends Model
{
    use HasFactory;

    protected $table = 'obras';

    protected $primaryKey = 'identificador';

    /**
     * Get all of the comments for the Construction
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function partes()
    {
        return $this->hasMany(Parte::class, 'obra_id', 'identificador');
    }
}
