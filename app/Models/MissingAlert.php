<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MissingAlert extends Model
{
    use HasFactory;

    protected $table = 'missing_alerts';

    protected $fillable = [
        'user_id',
        'category',
        'title',
        'identifier',
        'photo_path',
        'last_seen_location',
        'lat',
        'lng',
        'contact_phone',
        'reward',
        'status',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sightings()
    {
        return $this->hasMany(MissingAlertSighting::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}

