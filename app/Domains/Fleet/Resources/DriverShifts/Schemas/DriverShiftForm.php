<?php

namespace App\Domains\Fleet\Resources\DriverShifts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;

class DriverShiftForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('driver_id')
                    ->relationship('driver', 'full_name')
                    ->preload()
                    ->searchable()
                    ->required(),
                DateTimePicker::make('start_time')->displayFormat('d/m/Y')->required(),
                DateTimePicker::make('end_time')->displayFormat('d/m/Y')->required(),
                TextInput::make('break_duration_minutes')->numeric()->required(),
            ]);
    }
}
