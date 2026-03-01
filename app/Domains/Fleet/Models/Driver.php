<?php

namespace App\Domains\Fleet\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Domains\Fleet\Enums\LisenceType;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Driver extends Model
{
    use HasFactory, HasUuids;

    protected $casts = [
        'license_type' => LisenceType::class,
    ];

    protected $fillable = [
        'full_name',
        'phone_number',
        'license_type',
        'home_base_location',
    ];
}