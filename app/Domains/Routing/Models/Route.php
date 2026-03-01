<?php

namespace App\Domains\Routing\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Routing\Enums\RouteStatus;
use App\Domains\Fleet\Models\Vehicle;
use App\Domains\Fleet\Models\Driver;

class Route extends Model
{
    protected $casts = [
        'status' => RouteStatus::class,
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}