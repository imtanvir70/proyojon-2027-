<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyService extends Model
{
    use HasFactory;

    protected $table = 'emergency_services';

    protected $fillable = [
        'type',
        'name_bn',
        'name_en',
        'blood_group',
        'phone',
        'address',
        'lat',
        'lng',
        'last_donation_date',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}

