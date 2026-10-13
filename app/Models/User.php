<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'blood_group',
        'firebase_uid',
        'avatar',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function trafficAlerts()
    {
        return $this->hasMany(TrafficAlert::class);
    }

    public function missingAlerts()
    {
        return $this->hasMany(MissingAlert::class);
    }
}

