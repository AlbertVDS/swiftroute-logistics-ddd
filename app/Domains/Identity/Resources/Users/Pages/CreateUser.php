<?php

namespace App\Domains\Identity\Resources\Users\Pages;

use App\Domains\Identity\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
