<?php

namespace App\Domains\Fleet\Resources\DriverShifts\Pages;

use App\Domains\Fleet\Resources\DriverShifts\DriverShiftResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDriverShifts extends ListRecords
{
    protected static string $resource = DriverShiftResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
