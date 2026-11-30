<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'username')
                    ->searchable(['username'])
                    ->required(),
                Select::make('game_id')
                    ->relationship('game', 'game_title')
                    ->searchable(['game_title'])
                    ->required()
                    ->rules(function (Get $get, $record) {
                        return [
                            Rule::unique('reviews', 'game_id')
                                ->where(fn($query) => $query->where('user_id', $get('user_id')))
                                ->ignore($record?->review_id),
                        ];
                    })
                    ->validationMessages([
                        'unique' => 'User ini sudah melakukan review ke game tersebut',
                    ]),
                TextInput::make('star')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5),
                Textarea::make('body')
                    ->label('Review')
                    ->autosize()
                    ->minLength(5)
                    ->maxLength(1024)
                    ->default(null)
                    ->columnSpanFull()
                    ->trim(),
            ]);
    }
}
