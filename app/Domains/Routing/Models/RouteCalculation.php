<?php

namespace App\Domains\Routing\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RouteCalculation extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'route_calculations';

    protected $fillable = [
        'route_location_1',
        'route_location_2',
        'distance',
    ];

    protected $casts = [
        'distance' => 'float',
    ];

    /**
     * Get the first route location
     */
    public function location1()
    {
        return $this->belongsTo(RouteLocation::class, 'route_location_1', 'id');
    }

    /**
     * Get the second route location
     */
    public function location2()
    {
        return $this->belongsTo(RouteLocation::class, 'route_location_2', 'id');
    }
}
