<?php

namespace App\Domains\Fleet\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Domains\Fleet\Enums\FuelType;
use App\Domains\Fleet\Enums\VehicleStatus;

class Vehicle extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'license_plate',
        'make_model',
        'max_weight_kg',
        'max_volume_m3',
        'fuel_type',
        'status',
    ];

    protected $casts = [
        'fuel_type' => FuelType::class,
        'status' => VehicleStatus::class,
    ];
}