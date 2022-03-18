<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Propaganistas\LaravelPhone\PhoneNumber;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AccessSMS extends Model
{
    use HasFactory;

    protected $table = 'access_sms';

    protected $fillable = ['phone', 'device_uuid', 'code', 'used'];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($accessSMS) {
            $accessSMS->expires_at = Carbon::parse($accessSMS->created_at)->addMinutes(30);
            $accessSMS->phone = (string) PhoneNumber::make($accessSMS->phone)->ofCountry('ES'); // +3412345678;
        });
    }

    public function scopeAuthPhone($query, $phone, $code)
    {
        $now = now();
        return $query->where('phone', (string) PhoneNumber::make($phone)->ofCountry('ES'))
                    ->where('code', $code)
                    ->where('expires_at','>=', $now)
                    ->where('created_at','<=', $now)
                    ->where('used', false);
    }

    /**
     * Get user
     *
     * @return User
     */
    public function user() {
        return User::where('phone', $this->phone)->first();
    }

    /**
     * Get role
     *
     * @return Role
     */
    public function role() {
        return Role::where('name', $this->role_name)->first();
    }
}
