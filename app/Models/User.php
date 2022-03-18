<?php

namespace App\Models;

use App\Models\Role;
use App\Models\Employee;
use App\Models\Construction;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;
use Propaganistas\LaravelPhone\PhoneNumber;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($user) {
            $user->phone = (string) PhoneNumber::make($user->phone)->ofCountry('ES'); // +3412345678;
        });

        static::updating(function ($user) {
            $user->phone = (string) PhoneNumber::make($user->phone)->ofCountry('ES'); // +3412345678;
        });
    }

    // Scope
    public function scopePhoneAuth($query, $param)
    {
        if ($param) {
            $phone = (string) PhoneNumber::make($param)->ofCountry('ES');

            return $query->whereHas('role', function (Builder $query1) {
                $query1->whereIn('roles.id', [Role::ROLE_ADMINISTRATOR_ID,Role::ROLE_TEAM_MANAGER_ID]);
            })->where(function (Builder $query2) use ($phone){
                return $query2->where('phone', $phone)
                                ->orWhereHas('employee', function (Builder $query2) use ($phone) {
                                    $phoneConvert = str_replace(" ", "", PhoneNumber::make($phone)->formatNational()); //622964587
                                    $query2->where('telefono', 'like', "%$phoneConvert%")
                                            ->orWhere('telefono1', 'like', "%$phoneConvert%");
                                });
            });
        }

        return $query;
    }

    public function scopePhone($query, $param)
    {
        if ($param) {
            $phone = (string) PhoneNumber::make($param)->ofCountry('ES');

            return $query->where('phone', $phone);
        }

        return $query;
    }

    public function scopeRoleClient($query)
    {
        return $query->whereHas('role', function (Builder $query1) {
            $query1->where('roles.name', Role::ROLE_CLIENT_NAME);
        });
    }

    /**
     * Get the role that owns the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    /**
     * Get the user associated with the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function employee()
    {
        return $this->hasOne(Employee::class, 'identificador', 'trabajador_id');
    }

    /**
     * User is admin
     *
     * @return boolean
     */
    public function isAdministrator()
    {
        $role = $this->role;

        if ($role && $role->id == Role::ROLE_ADMINISTRATOR_ID) {
            return true;
        }

        return false;
    }

    /**
     * The roles that belong to the Construction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function administration_constructions(): BelongsToMany
    {
        return $this->belongsToMany(Construction::class, 'obra_firmante', 'firmante_id', 'obra_id')
                    ->withPivot('id','obra_id','firmante_id')
                    ->withTimestamps();
    }
}
