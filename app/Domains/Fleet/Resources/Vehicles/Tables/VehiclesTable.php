<?php

namespace App\Domains\Fleet\Resources\Vehicles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class VehiclesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('license_plate')->label('License Plate')->searchable()->sortable(),
                TextColumn::make('make_model')->label('Make & Model')->searchable()->sortable(),
                TextColumn::make('max_weight_kg')->label('Max Weight (kg)')->searchable()->sortable(),
                TextColumn::make('max_volume_m3')->label('Max Volume (m³)')->searchable()->sortable(),
                TextColumn::make('fuel_type')->label('Fuel Type')->searchable()->sortable(),
                TextColumn::make('status')->label('Status')->searchable()->sortable(),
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
