<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    use HasFactory;

    protected $table = 'service_categories';

    protected $fillable = [
        'slug',
        'name_bn',
        'name_en',
        'subtitle_bn',
        'subtitle_en',
        'icon',
        'color',
        'bg_color',
        'link_url',
        'sort_order',
        'is_active',
        'show_in_nearby',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_in_nearby' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function emergencyServices()
    {
        return $this->hasMany(EmergencyService::class, 'type', 'slug');
    }
}
