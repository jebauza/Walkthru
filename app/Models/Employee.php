<?php

namespace App\Models;

use App\Models\User;
use App\Models\Parte;
use App\Models\Construction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Propaganistas\LaravelPhone\PhoneNumber;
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
        return trim(($this->nombre ?? '') . ($this->apellidos ? ' ' . $this->apellidos : ''));
    }

    // Scope
    public function scopePhone($query, $param)
    {
        if ($param) {
            $phone = (string) PhoneNumber::make($param)->ofCountry('ES');
            $phoneConvert = str_replace(" ", "", PhoneNumber::make($phone)->formatNational()); //622964587

            return $query->where('telefono', 'like', "%$phoneConvert%")
                    ->orWhere('telefono1', 'like', "%$phoneConvert%");

        }

        return $query;
    }

    public function scopeCanMakePart($query)
    {
        return $query->has('constructionsCanMakePart', '>', 0);
    }

    /* public function scopeBelongsConstruction($query, $constructionId)
    {
        if ($constructionId) {
            return $query->whereHas('constructions', function (Builder $query1) use ($constructionId){
                $query1->where('obras.identificador', $constructionId);
            });
        }

        return $query;
    } */

    /* public function scopeFilterByAuthEmployee($query, User $u = null)
    {
        $user = $u ?? auth()->user();
        if ($user && $user->isAdministrator() == false) {
            $employee = $user->employee;
            $constructionIdsCanMakePart = $employee->constructionsCanMakePart->pluck('identificador');

            return $query->whereHas('constructions', function (Builder $query1) use ($constructionIdsCanMakePart){
                $query1->whereIn('obras.identificador', $constructionIdsCanMakePart);
            });
        }

        return $query;
    } */

    /**
     * Get the user that owns the Employee
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'identificador', 'trabajador_id');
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

    /**
     * The roles that belong to the Constructions
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function constructions()
    {
        return $this->belongsToMany(Construction::class, 'obra_trabajador', 'trabajador_id', 'obra_id')
                    ->withPivot('id','trabajador_id','obra_id', 'can_part')
                    ->withTimestamps();
    }

    /**
     * The roles that belong to the Constructions can make part
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function constructionsCanMakePart()
    {
        return $this->belongsToMany(Construction::class, 'obra_trabajador', 'trabajador_id', 'obra_id')
                    ->wherePivot('can_part', 1)
                    ->withPivot('id','trabajador_id','obra_id', 'can_part')
                    ->withTimestamps();
    }

    /**
     * The employee can write part in some construction
     *
     * @return boolean
     */
    public function canMakePart()
    {
        return $this->constructionsCanMakePart()->count() > 0;
    }
}
