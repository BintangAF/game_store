<?php

namespace App\Filament\Resources\Users\RelationManagers;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Models\OrderItem;
use Filament\Actions\DeleteAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PurchasedGamesRelationManager extends RelationManager
{
    protected static string $relationship = 'orderItems';

    protected static ?string $title = 'Purchased games';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->whereHas('order', fn (Builder $order) => $order->where('status', 'paid'))
                ->with(['game', 'order']))
            ->columns([
                TextColumn::make('game.game_title')
                    ->label('Game')
                    ->searchable(),
                TextColumn::make('order_id')
                    ->label('Order #')
                    ->url(fn (OrderItem $record): string => OrderResource::getUrl('edit', ['record' => $record->order_id])),
                TextColumn::make('price_at_purchase')
                    ->label('Price paid')
                    ->money('IDR'),
                TextColumn::make('order.created_at')
                    ->label('Purchased')
                    ->dateTime(),
            ])
            ->defaultSort(fn (Builder $query) => $query->orderByDesc('order_items.id'))
            ->recordActions([
                DeleteAction::make()
                    ->label('Revoke')
                    ->modalHeading('Revoke game from this user?')
                    ->modalDescription('Game dihapus dari order dan hilang dari koleksi user. Total order dihitung ulang.'),
            ]);
    }
}
