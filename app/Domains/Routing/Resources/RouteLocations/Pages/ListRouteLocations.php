<?php

namespace App\Domains\Routing\Resources\RouteLocations\Pages;

use App\Domains\Routing\Resources\RouteLocations\RouteLocationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRouteLocations extends ListRecords
{
    protected static string $resource = RouteLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
