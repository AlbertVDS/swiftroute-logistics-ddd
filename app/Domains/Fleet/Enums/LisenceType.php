<?php

namespace App\Domains\Fleet\Enums;

use Filament\Support\Contracts\HasLabel;

enum LisenceType: string implements HasLabel
{
    case B = 'B';
    case BE = 'B+E';
    case AM = 'AM';
    case A1 = 'A1';
    case A2 = 'A2';
    case A = 'A';
    case C1 = 'C1';
    case C1E = 'C1+E';
    case C = 'C';
    case CE = 'C+E';
    case D1 = 'D1';
    case D1E = 'D1+E';
    case D = 'D';
    case DE = 'D+E';
    case T = 'T';
    case L = 'L';

    public function getLabel(): ?string
    {
        return $this->value;
    }
}
