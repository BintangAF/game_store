<?php

namespace App\Filament\Resources\Carts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class CartForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'username')
                    ->required()
                    ->searchable(),
                Select::make('game_id')
                    ->relationship('game', 'game_title')
                    ->required()
                    ->searchable()
                    ->rules(function (Get $get, $record) {
                        return [
                            Rule::unique('carts', 'game_id')
                                ->where(fn($query) => $query->where('user_id', $get('user_id')))
                                ->ignore($record?->cart_id),
                        ];
                    })
                    ->validationMessages([
                        'unique' => 'User ini sudah memiliki game tersebut di cart',
                    ]),
            ]);
    }
}
