<?php

namespace App\Domains\Fleet\Resources\Vehicles;

use App\Domains\Fleet\Resources\Vehicles\Pages\CreateVehicle;
use App\Domains\Fleet\Resources\Vehicles\Pages\EditVehicle;
use App\Domains\Fleet\Resources\Vehicles\Pages\ListVehicles;
use App\Domains\Fleet\Resources\Vehicles\Schemas\VehicleForm;
use App\Domains\Fleet\Resources\Vehicles\Tables\VehiclesTable;
use App\Domains\Fleet\Models\Vehicle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VehicleResource extends Resource
{
    protected static \UnitEnum|string|null $navigationGroup = 'Fleet Management';
    protected static ?string $model = Vehicle::class;

    protected static ?string $recordTitleAttribute = 'Vehicles';

    public static function form(Schema $schema): Schema
    {
        return VehicleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VehiclesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVehicles::route('/'),
            'create' => CreateVehicle::route('/create'),
            'edit' => EditVehicle::route('/{record}/edit'),
        ];
    }
}
