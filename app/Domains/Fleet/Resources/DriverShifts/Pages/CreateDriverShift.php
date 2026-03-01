<?php

namespace App\Domains\Fleet\Resources\DriverShifts\Pages;

use App\Domains\Fleet\Resources\DriverShifts\DriverShiftResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDriverShift extends CreateRecord
{
    protected static string $resource = DriverShiftResource::class;
}
