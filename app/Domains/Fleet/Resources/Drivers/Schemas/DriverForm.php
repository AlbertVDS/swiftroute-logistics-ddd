<?php

namespace App\Domains\Fleet\Resources\Drivers\Schemas;

use App\Domains\Fleet\Enums\LisenceType;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class DriverForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')->required(),
                TextInput::make('phone_number')->tel()->required(),
                Select::make('license_type')
                    ->options(LisenceType::class)
                    ->required(),
                TextInput::make('home_base_location')->required(),
                    
            ]);
    }
}
