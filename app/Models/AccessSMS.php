<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Propaganistas\LaravelPhone\PhoneNumber;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AccessSMS extends Model
{
    use HasFactory;

    protected $table = 'access_sms';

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
}
