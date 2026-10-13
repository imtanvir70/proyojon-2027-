<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrafficAlert extends Model
{
    use HasFactory;

    protected $table = 'traffic_alerts';

    protected $fillable = [
        'user_id',
        'category',
        'road_name',
        'city',
        'note',
        'lat',
        'lng',
        'upvotes',
        'status',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'lat' => 'float',
        'lng' => 'float',
        'upvotes' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->where('expires_at', '>', now());
    }
}

