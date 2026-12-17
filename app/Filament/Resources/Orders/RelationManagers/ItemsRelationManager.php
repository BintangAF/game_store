<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use App\Models\Game;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Games in this order';

    // public function form(Schema $schema): Schema
    // {
    //     return $schema
    //         ->components([
    //             Select::make('game_id')
    //                 ->label('Game')
    //                 ->relationship('game', 'game_title')
    //                 ->searchable()
    //                 ->preload()
    //                 ->required()
    //                 ->live()
    //                 ->afterStateUpdated(function ($state, Set $set): void {
    //                     if ($state && ($game = Game::find($state))) {
    //                         $set('price_at_purchase', $game->game_price);
    //                     }
    //                 })
    //                 ->rules(fn (?Model $record): array => [
    //                     Rule::unique('order_items', 'game_id')
    //                         ->where('order_id', $this->getOwnerRecord()->getKey())
    //                         ->ignore($record?->getKey()),
    //                 ])
    //                 ->validationMessages([
    //                     'unique' => 'Game ini sudah ada di order tersebut.',
    //                 ]),
    //             TextInput::make('price_at_purchase')
    //                 ->label('Price at purchase')
    //                 ->numeric()
    //                 ->prefix('Rp')
    //                 ->minValue(0)
    //                 ->required(),
    //         ]);
    // }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('game.game_title')
                    ->label('Game')
                    ->searchable(),
                TextColumn::make('price_at_purchase')
                    ->label('Price at purchase')
                    ->money('IDR'),
            ]);
            // ->headerActions([
            //     CreateAction::make(),
            // ])
            // ->recordActions([
            //     EditAction::make(),
            //     DeleteAction::make(),
            // ]);
    }
}
