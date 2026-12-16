<?php

namespace App\Filament\Resources\Libraries\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class LibraryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'username')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live(),
                Select::make('game_id')
                    ->relationship('game', 'game_title')
                    ->searchable()
                    ->required()
                    ->preload()
                    ->rules(function (Get $get, $record) {
                        return [
                            Rule::unique('libraries', 'game_id')
                                ->where(fn($query) => $query->where('user_id', $get('user_id')))
                                ->ignore($record?->id),
                        ];
                    })
                    ->validationMessages([
                        'unique' => 'User ini sudah memiliki game tersebut di library',
                    ]),
                Select::make('order_id')
                    ->relationship('order', 'order_id')
                    ->searchable()
                    ->hidden(),
            ]);
    }
}
