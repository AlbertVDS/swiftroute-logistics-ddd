<?php

namespace App\Domains\Fleet\Resources\DriverShifts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class DriverShiftsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('driver.full_name')->label('Driver Name')->searchable()->sortable(),
                TextColumn::make('start_time')->label('Start Time')->dateTime()->searchable()->sortable(),
                TextColumn::make('end_time')->label('End Time')->dateTime()->searchable()->sortable(),
                TextColumn::make('break_duration_minutes')->label('Break Duration (minutes)')->numeric()->searchable()->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
