<?php

namespace App\Domains\Routing\Resources\Routes\Pages;

use App\Domains\Routing\Resources\Routes\RouteResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRoute extends CreateRecord
{
    protected static string $resource = RouteResource::class;
}
