<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model
{
    use HasFactory;

    protected $table = 'blood_requests';

    protected $fillable = [
        'patient_name',
        'blood_group',
        'bags_needed',
        'urgency',
        'hospital_name',
        'lat',
        'lng',
        'phone',
        'note',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'bags_needed' => 'integer',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}
