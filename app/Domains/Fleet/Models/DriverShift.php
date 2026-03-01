<?php

namespace App\Domains\Fleet\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class DriverShift extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'driver_id',
        'start_time',
        'end_time',
        'break_duration_minutes',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}