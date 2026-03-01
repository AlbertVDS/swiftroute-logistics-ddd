<?php

namespace App\Domains\Fleet\Enums;

use Filament\Support\Contracts\HasLabel;

enum VehicleStatus: string implements HasLabel
{
    case ACTIVE = 'active';
    case MAINTENANCE = 'maintenance';
    case RETIRED = 'retired';

    public function getLabel(): string
    {
        return $this->value;
    }
}