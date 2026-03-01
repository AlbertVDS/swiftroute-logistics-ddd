<?php

namespace App\Domains\Routing\Resources\RouteLocations;

use App\Domains\Routing\Resources\RouteLocations\Pages\CreateRouteLocation;
use App\Domains\Routing\Resources\RouteLocations\Pages\EditRouteLocation;
use App\Domains\Routing\Resources\RouteLocations\Pages\ListRouteLocations;
use App\Domains\Routing\Resources\RouteLocations\Schemas\RouteLocationForm;
use App\Domains\Routing\Resources\RouteLocations\Tables\RouteLocationsTable;
use App\Domains\Routing\Models\RouteLocation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RouteLocationResource extends Resource
{
    protected static \UnitEnum|string|null $navigationGroup = 'Routing Management';
    protected static ?string $model = RouteLocation::class;

    protected static ?string $recordTitleAttribute = 'Route Locations';

    public static function form(Schema $schema): Schema
    {
        return RouteLocationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RouteLocationsTable::configure($table);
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
            'index' => ListRouteLocations::route('/'),
            'create' => CreateRouteLocation::route('/create'),
            'edit' => EditRouteLocation::route('/{record}/edit'),
        ];
    }
}
