<?php

namespace App\Domains\Fleet\Resources\Vehicles\Pages;

use App\Domains\Fleet\Resources\Vehicles\VehicleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVehicle extends CreateRecord
{
    protected static string $resource = VehicleResource::class;
}
