<?php

namespace App\Domains\Fleet\Resources\VehicleAssignments;

use App\Domains\Fleet\Resources\VehicleAssignments\Pages\CreateVehicleAssignment;
use App\Domains\Fleet\Resources\VehicleAssignments\Pages\EditVehicleAssignment;
use App\Domains\Fleet\Resources\VehicleAssignments\Pages\ListVehicleAssignments;
use App\Domains\Fleet\Resources\VehicleAssignments\Schemas\VehicleAssignmentForm;
use App\Domains\Fleet\Resources\VehicleAssignments\Tables\VehicleAssignmentsTable;
use App\Domains\Fleet\Models\VehicleAssignment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VehicleAssignmentResource extends Resource
{
    protected static \UnitEnum|string|null $navigationGroup = 'Fleet Management';
    
    protected static ?string $model = VehicleAssignment::class;

    protected static ?string $recordTitleAttribute = 'Vehicle Assignments';

    public static function form(Schema $schema): Schema
    {
        return VehicleAssignmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VehicleAssignmentsTable::configure($table);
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
            'index' => ListVehicleAssignments::route('/'),
            'create' => CreateVehicleAssignment::route('/create'),
            'edit' => EditVehicleAssignment::route('/{record}/edit'),
        ];
    }
}
