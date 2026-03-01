<?php

namespace App\Domains\Routing\Enums;

use Filament\Support\Contracts\HasLabel;

enum RouteTypes: string implements HasLabel
{
    case PICKUP = 'pickup';
    case DELIVERY = 'delivery';
    case REFUEL = 'refuel';
    case DEPOT = 'depot';

    public function getLabel(): string
    {
        return $this->value;
    }
}
