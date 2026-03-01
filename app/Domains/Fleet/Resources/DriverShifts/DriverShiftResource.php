<?php

namespace App\Domains\Fleet\Resources\DriverShifts;

use App\Domains\Fleet\Resources\DriverShifts\Pages\CreateDriverShift;
use App\Domains\Fleet\Resources\DriverShifts\Pages\EditDriverShift;
use App\Domains\Fleet\Resources\DriverShifts\Pages\ListDriverShifts;
use App\Domains\Fleet\Resources\DriverShifts\Schemas\DriverShiftForm;
use App\Domains\Fleet\Resources\DriverShifts\Tables\DriverShiftsTable;
use App\Domains\Fleet\Models\DriverShift;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DriverShiftResource extends Resource
{
    protected static \UnitEnum|string|null $navigationGroup = 'Fleet Management';
    
    protected static ?string $model = DriverShift::class;

    protected static ?string $recordTitleAttribute = 'Driver Shifts';

    public static function form(Schema $schema): Schema
    {
        return DriverShiftForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DriverShiftsTable::configure($table);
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
            'index' => ListDriverShifts::route('/'),
            'create' => CreateDriverShift::route('/create'),
            'edit' => EditDriverShift::route('/{record}/edit'),
        ];
    }
}
