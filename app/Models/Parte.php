<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Construction;
use App\Models\DetalleParte;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Parte extends Model
{
    use HasFactory;

    protected $table = 'partes';

    protected $primaryKey = 'identificador';

    // Scope
    public function scopeFilterByAuthEmployee($query, User $u = null)
    {
        $user = $u ?? auth()->user();
        if ($user && $user->isAdministrator() == false) {
            $employee = $user->employee;
            $constructionIdsCanMakePart = $employee->constructionsCanMakePart->pluck('identificador');

            return $query->whereIn('obra_id', $constructionIdsCanMakePart);
        }

        return $query;
    }

    public function scopeFilterDateRange($query, Carbon $start = null, Carbon $end = null)
    {
        if ($start && $end) {
            return $query->whereDate('fecha', '>=', $start->toDateString())
                            ->whereDate('fecha', '<=', $end->toDateString());
        }

        return $query;
    }

    public function scopeFilterConstruction($query, $constructionId)
    {
        if ($constructionId) {
            return $query->where('obra_id', $constructionId);
        }

        return $query;
    }

    public function scopeFilterConstructions($query, $constructionIds = null)
    {
        if (is_array($constructionIds)) {
            return $query->whereIn('obra_id', $constructionIds);
        }

        return $query;
    }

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

    /**
     * Get all of the comments for the TempPart
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function detalleParte()
    {
        return $this->hasMany(DetalleParte::class, 'parte_id', 'identificador');
    }
}
