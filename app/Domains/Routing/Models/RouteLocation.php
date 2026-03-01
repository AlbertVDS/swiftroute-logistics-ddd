<?php

namespace App\Domains\Routing\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Domains\Routing\Enums\RouteTypes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RouteLocation extends Model
{
    use HasFactory, HasUuids;

    protected $casts = [
        'type' => RouteTypes::class
    ];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    /**
     * Get calculations where this location is the starting point
     */
    public function calculationsFrom()
    {
        return $this->hasMany(RouteCalculation::class, 'route_location_1', 'id');
    }

    /**
     * Get calculations where this location is the ending point
     */
    public function calculationsTo()
    {
        return $this->hasMany(RouteCalculation::class, 'route_location_2', 'id');
    }
}