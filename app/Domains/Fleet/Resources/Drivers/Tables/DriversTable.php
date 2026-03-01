<?php

namespace App\Domains\Fleet\Resources\Drivers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class DriversTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->label('Full Name')->searchable()->sortable(),
                TextColumn::make('phone_number')->label('Phone Number')->searchable()->sortable(),
                TextColumn::make('license_type')->label('License Type')->searchable()->sortable(),
                TextColumn::make('home_base_location')->label('Home Base Location')->searchable()->sortable(),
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
