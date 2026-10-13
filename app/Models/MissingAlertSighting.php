<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MissingAlertSighting extends Model
{
    use HasFactory;

    protected $table = 'missing_alert_sightings';

    protected $fillable = [
        'missing_alert_id',
        'reporter_phone',
        'location_name',
        'lat',
        'lng',
        'note',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function missingAlert()
    {
        return $this->belongsTo(MissingAlert::class);
    }
}

