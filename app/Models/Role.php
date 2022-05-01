<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    const ROLE_ADMINISTRATOR_ID = 1;
    const ROLE_TEAM_MANAGER_ID = 2;
    const ROLE_CLIENT_ID = 3;
    const ROLE_ADMINISTRATOR_NAME = 'administrator';
    const ROLE_TEAM_MANAGER_NAME = 'team_manager';
    const ROLE_CLIENT_NAME = 'client';

    protected $fillable = ['display_name'];

    /**
     * Get all of the users for the Role
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users()
    {
        return $this->hasMany(User::class, 'role_id', 'id');
    }
}
