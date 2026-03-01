<?php

namespace App\Domains\Fleet\Resources\VehicleAssignments\Pages;

use App\Domains\Fleet\Resources\VehicleAssignments\VehicleAssignmentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVehicleAssignment extends CreateRecord
{
    protected static string $resource = VehicleAssignmentResource::class;
}
