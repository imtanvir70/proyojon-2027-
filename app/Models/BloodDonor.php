<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodDonor extends Model
{
    use HasFactory;

    protected $table = 'blood_donors';

    protected $fillable = [
        'name',
        'blood_group',
        'phone',
        'address',
        'lat',
        'lng',
        'diseases',
        'last_donation_date',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_donation_date' => 'date',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}

