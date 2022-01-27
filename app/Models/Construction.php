<?php

namespace App\Models;

use App\Models\Parte;
use App\Models\Employee;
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

    /**
     * The roles that belong to the employees
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'obra_trabajador', 'obra_id', 'trabajador_id')
                    ->withPivot('id','trabajador_id','obra_id', 'can_part')
                    ->withTimestamps();
    }
}
