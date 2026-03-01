<?php

namespace App\Domains\Routing\Resources\Routes;

use App\Domains\Routing\Resources\Routes\Pages\CreateRoute;
use App\Domains\Routing\Resources\Routes\Pages\EditRoute;
use App\Domains\Routing\Resources\Routes\Pages\ListRoutes;
use App\Domains\Routing\Resources\Routes\Schemas\RouteForm;
use App\Domains\Routing\Resources\Routes\Tables\RoutesTable;
use App\Domains\Routing\Models\Route;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RouteResource extends Resource
{
    protected static \UnitEnum|string|null $navigationGroup = 'Routing Management';
    protected static ?string $model = Route::class;

    protected static ?string $recordTitleAttribute = 'Routes';

    public static function form(Schema $schema): Schema
    {
        return RouteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RoutesTable::configure($table);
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
            'index' => ListRoutes::route('/'),
            'create' => CreateRoute::route('/create'),
            'edit' => EditRoute::route('/{record}/edit'),
        ];
    }
}
