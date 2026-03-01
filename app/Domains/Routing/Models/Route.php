<?php

namespace App\Domains\Routing\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Domains\Routing\Enums\RouteStatus;
use App\Domains\Fleet\Models\Vehicle;
use App\Domains\Fleet\Models\Driver;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Route extends Model
{
    use HasFactory, HasUuids;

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

    public function locations()
    {
        return $this->hasMany(RouteLocation::class);
    }
}