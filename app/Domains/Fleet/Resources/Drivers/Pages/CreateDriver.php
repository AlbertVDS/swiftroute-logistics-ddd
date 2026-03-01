<?php

namespace App\Domains\Fleet\Resources\Drivers\Pages;

use App\Domains\Fleet\Resources\Drivers\DriverResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDriver extends CreateRecord
{
    protected static string $resource = DriverResource::class;
}
