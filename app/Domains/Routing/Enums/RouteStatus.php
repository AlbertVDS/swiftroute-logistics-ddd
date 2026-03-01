<?php

namespace App\Domains\Routing\Enums;

use Filament\Support\Contracts\HasLabel;

enum RouteStatus: string implements HasLabel
{
   case DRAFT = 'draft';
   case OPTIMIZED = 'optimized';
   case ACTIVE = 'active';
   case COMPLETED = 'completed';
   case CANCELLED = 'cancelled';

   public function getLabel(): string
   {
       return $this->value;
   }
}
