<?php

namespace App\Domains\Routing\Resources\RouteLocations\Pages;

use App\Domains\Routing\Resources\RouteLocations\RouteLocationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRouteLocation extends EditRecord
{
    protected static string $resource = RouteLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
