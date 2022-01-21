<?php

namespace App\Models;

use App\Models\Employee;
use App\Models\Construction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Parte extends Model
{
    use HasFactory;

    protected $table = 'partes';

    protected $primaryKey = 'identificador';

    /**
     * Get the user that owns the construction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function construction()
    {
        return $this->belongsTo(Construction::class, 'obra_id', 'identificador');
    }

    /**
     * The roles that belong to the Parte
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function detail_employees()
    {
        return $this->belongsToMany(Employee::class, 'detalleparte', 'parte_id', 'empleado_id')
                    ->withPivot('id', 'concepto','hr_cliente','hr_trabajador','medicion')
                    ->withTimestamps();
    }
}
