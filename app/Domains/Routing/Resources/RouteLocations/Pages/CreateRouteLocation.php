<?php

namespace App\Domains\Routing\Resources\RouteLocations\Pages;

use App\Domains\Routing\Resources\RouteLocations\RouteLocationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRouteLocation extends CreateRecord
{
    protected static string $resource = RouteLocationResource::class;
}
