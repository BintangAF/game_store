<?php

namespace App\Filament\Resources\Users\RelationManagers;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Library;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class GamesOwnedRelationManager extends RelationManager
{
    protected static string $relationship = 'libraries';

    protected static ?string $title = 'Games owned';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['game', 'order']))
            ->columns([
                TextColumn::make('game.game_title')
                    ->label('Game')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('order_id')
                    ->label('Order #')
                    ->placeholder('Free claim')
                    ->formatStateUsing(fn ($state): string => $state === null ? 'Free claim' : "#{$state}")
                    ->url(fn (Library $record): ?string => $record->order_id === null
                        ? null
                        : OrderResource::getUrl('edit', ['record' => $record->order_id])),
                TextColumn::make('created_at')
                    ->label('Added to library')
                    ->dateTime(),
            ])
            ->defaultSort(fn (Builder $query) => $query->orderByDesc('libraries.created_at'));
    }
}
