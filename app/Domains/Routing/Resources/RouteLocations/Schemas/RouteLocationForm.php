<?php

namespace App\Domains\Routing\Resources\RouteLocations\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use App\Domains\Routing\Enums\RouteTypes;

class RouteLocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('route_id')
                    ->label('Route')
                    ->relationship('route', 'name')
                    ->searchable(),
                TextInput::make('stop_order'),
                TextInput::make('latitude'),
                TextInput::make('longitude'),
                TextInput::make('address'),
                Select::make('type')
                    ->options(RouteTypes::class)
                    ->required(),
                DateTimePicker::make('arrival_estimated_at'),
                DateTimePicker::make('arrival_actual_at')
            ]);
    }
}
