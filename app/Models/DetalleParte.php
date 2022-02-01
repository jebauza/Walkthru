<?php

namespace App\Models;

use App\Models\Parte;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Relations\Pivot;

class DetalleParte extends Pivot
{
    protected $table = 'detalleparte';

    /**
     * Get the user that owns the TempPDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function parte()
    {
        return $this->belongsTo(Parte::class, 'parte_id', 'identificador');
    }

    /**
     * Get the user that owns the TempPDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'empleado_id', 'identificador');
    }
}
