<?php

namespace App\Models;

use App\Models\User;
use App\Models\Parte;
use App\Models\Client;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Construction extends Model
{
    use HasFactory;

    protected $table = 'obras';

    protected $primaryKey = 'identificador';

    // Scope
    public function scopeFilterByAuthEmployee($query, User $u = null)
    {
        $user = $u ?? auth()->user();
        if ($user && $user->isAdministrator() == false) {
            return $query->whereHas('employees.user', function (Builder $query1) use ($user){
                $query1->where('id', $user->id);
            });
        }

        return $query;
    }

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
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'obra_trabajador', 'obra_id', 'trabajador_id')
                    ->withPivot('id','trabajador_id','obra_id', 'can_part')
                    ->withTimestamps();
    }

    /**
     * Get the client for the Construction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'cliente_id', 'identificador');
    }
}
