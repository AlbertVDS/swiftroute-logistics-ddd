<?php

namespace App\Domains\Routing\Resources\Routes\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use App\Domains\Routing\Enums\RouteStatus;


class RouteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('vehicle_id')->label('Vehicle')
                ->relationship('vehicle', 'license_plate')
                    ->preload()
                ->relationship('vehicle', 'license_plate')->searchable(),
                Select::make('driver_id')->label('Driver')->relationship('driver', 'full_name')->searchable(),
                Select::make('status')
                    ->options(RouteStatus::class)
                    ->required(),
                DateTimePicker::make('optimized_at'),
                TextInput::make('total_distance'),
                TextInput::make('total_duration')
            ]);
    }
}
