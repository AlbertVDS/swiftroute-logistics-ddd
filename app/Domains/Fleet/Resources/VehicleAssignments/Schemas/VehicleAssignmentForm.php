<?php

namespace App\Domains\Fleet\Resources\VehicleAssignments\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;

class VehicleAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('vehicle_id')
                    ->relationship('vehicle', 'license_plate')
                    ->preload(),
                Select::make('driver_id')
                    ->relationship('driver', 'full_name')
                    ->preload(),
                DateTimePicker::make('assigned_at')->displayFormat('Y-m-d H:i')->required(),
                DateTimePicker::make('unassigned_at')->displayFormat('Y-m-d H:i'),
            ]);
    }
}
