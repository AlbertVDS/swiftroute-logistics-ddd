<?php

namespace App\Domains\Fleet\Resources\VehicleAssignments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class VehicleAssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('vehicle.license_plate')->label('Vehicle License Plate')->searchable()->sortable(),
                TextColumn::make('vehicle.make_model')->label('Vehicle Make & Model')->searchable()->sortable(),
                TextColumn::make('driver.full_name')->label('Driver Name')->searchable()->sortable(),
                TextColumn::make('assigned_at')->label('Assigned At')->dateTime()->searchable()->sortable(),
                TextColumn::make('unassigned_at')->label('Unassigned At')->dateTime()->searchable()->sortable(),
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
