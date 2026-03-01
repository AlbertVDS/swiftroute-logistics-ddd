<?php

namespace App\Domains\Fleet\Enums;

use Filament\Support\Contracts\HasLabel;

enum FuelType: string implements HasLabel
{
    case GASOLINE = 'gasoline';
    case DIESEL = 'diesel';
    case ELECTRIC = 'electric';
    case HYBRID = 'hybrid';
    case PLUG_IN_HYBRID = 'plug-in hybrid';
    case HYDROGEN = 'hydrogen';
    case LPG = 'lpg';
    case OTHER = 'other';

    public function getLabel(): string
    {
        return $this->value;
    }
}
