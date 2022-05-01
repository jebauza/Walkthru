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
use Propaganistas\LaravelPhone\PhoneNumber;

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

    public function scopePhoneClient($query, String $param = null)
    {
        if ($param) {
            $phone = (string) PhoneNumber::make($param)->ofCountry('ES');
            $phoneConvert = str_replace(" ", "", PhoneNumber::make($phone)->formatNational()); //622964587

            return $query->where('firma1_telefono', $phoneConvert)
                            ->orWhere('firma2_telefono', $phoneConvert);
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

    /**
     * Method getUsers
     *
     * @return Collection User
     */
    public function getUsers()
    {
        $phone1 = $this->firma1_telefono ? (string) PhoneNumber::make($this->firma1_telefono)->ofCountry('ES') : null; //+34622783625
        $phone2 = $this->firma2_telefono ? (string) PhoneNumber::make($this->firma2_telefono)->ofCountry('ES') : null; //+34622783625

        return User::roleClient()
                    ->where(function ($query) use ($phone1, $phone2){
                        $query->where('phone', $phone1 ?? '-1')
                                ->orWhere('phone', $phone2 ?? '-1');
                    })
                    ->get();
    }

    /**
     * The roles that belong to the Construction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function signatories(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'obra_firmante', 'obra_id', 'firmante_id')
                    ->withPivot('id','obra_id','firmante_id')
                    ->withTimestamps();
    }

    /**
     * Method checkPhoneClient
     *
     * @param String $phone [explicite description]
     *
     * @return Boolean
     */
    public function isPhoneClient(String $phone)
    {
        $phoneConvert = str_replace(" ", "", PhoneNumber::make((string) PhoneNumber::make($phone)->ofCountry('ES'))->formatNational()); //622964587
        $phone1 = $this->firma1_telefono ? str_replace(" ", "", PhoneNumber::make((string) PhoneNumber::make($this->firma1_telefono)->ofCountry('ES'))->formatNational()) : null; //622964587
        $phone2 = $this->firma2_telefono ? str_replace(" ", "", PhoneNumber::make((string) PhoneNumber::make($this->firma2_telefono)->ofCountry('ES'))->formatNational()) : null; //622964587

        return ($phoneConvert && ($phoneConvert == $phone1 || $phoneConvert == $phone2));
    }
}
