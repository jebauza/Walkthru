<?php

namespace App\Models;

use App\Models\User;
use App\Models\Parte;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'trabajadores';

    protected $primaryKey = 'identificador';

    protected $appends = ['fullName'];

    // Attributes
    function getFullNameAttribute()
    {
        return $this->nombre . ($this->apellidos ? ' ' . $this->apellidos : '');
    }

    /**
     * Get the user that owns the Employee
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'trabajador_id', 'identificador');
    }

    /**
     * The roles that belong to the Parte
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function partes()
    {
        return $this->belongsToMany(Parte::class, 'detalleparte', 'empleado_id', 'parte_id')
                    ->withPivot('id', 'concepto','hr_cliente','hr_trabajador','medicion')
                    ->withTimestamps();
    }
}
