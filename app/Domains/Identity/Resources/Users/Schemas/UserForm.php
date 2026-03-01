<?php

namespace App\Domains\Identity\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                TextInput::make('email')->email()->required(),
                TextInput::make('password')->password()->required()->visibleOn('create'),
                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->preload(),
            ]);
    }
}
