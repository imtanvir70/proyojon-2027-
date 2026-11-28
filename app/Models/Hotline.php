<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotline extends Model
{
    use HasFactory;

    protected $table = 'hotlines';

    protected $fillable = [
        'number',
        'number_bn',
        'name_bn',
        'name_en',
        'desc_bn',
        'desc_en',
        'icon',
        'color_class',
        'tint_class',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}
