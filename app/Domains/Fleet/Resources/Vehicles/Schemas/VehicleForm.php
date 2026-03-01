<?php

namespace App\Domains\Fleet\Resources\Vehicles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use App\Domains\Fleet\Enums\FuelType;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('license_plate')->required(),
                TextInput::make('make_model')->required(),
                TextInput::make('max_weight_kg')->numeric()->required(),
                TextInput::make('max_volume_m3')->numeric()->required(),
                Select::make('fuel_type')
                    ->options(FuelType::class)
                    ->required(),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'maintenance' => 'Maintenance',
                        'retired' => 'Retired',
                    ])
            ]);
    }
}
