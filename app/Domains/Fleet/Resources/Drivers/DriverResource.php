<?php

namespace App\Domains\Fleet\Resources\Drivers;

use App\Domains\Fleet\Resources\Drivers\Pages\CreateDriver;
use App\Domains\Fleet\Resources\Drivers\Pages\EditDriver;
use App\Domains\Fleet\Resources\Drivers\Pages\ListDrivers;
use App\Domains\Fleet\Resources\Drivers\Schemas\DriverForm;
use App\Domains\Fleet\Resources\Drivers\Tables\DriversTable;
use App\Domains\Fleet\Models\Driver;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DriverResource extends Resource
{
    protected static \UnitEnum|string|null $navigationGroup = 'Fleet Management';
    
    protected static ?string $model = Driver::class;

    protected static ?string $recordTitleAttribute = 'Drivers';

    public static function form(Schema $schema): Schema
    {
        return DriverForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DriversTable::configure($table);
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
            'index' => ListDrivers::route('/'),
            'create' => CreateDriver::route('/create'),
            'edit' => EditDriver::route('/{record}/edit'),
        ];
    }
}
