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
}