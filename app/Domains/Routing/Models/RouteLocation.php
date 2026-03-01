<?php

namespace App\Domains\Routing\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Routing\Enums\RouteTypes;

class RouteLocation extends Model
{
    protected $casts = [
        'type' => RouteTypes::class
    ];
}