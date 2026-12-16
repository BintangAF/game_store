<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_id')
                    ->label('Order #')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('user.username')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('items_count')
                    ->label('Games')
                    ->counts('items'),
                TextColumn::make('total_amount')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Order::STATUSES[$state] ?? $state)
                    ->color(fn (string $state): string => Order::STATUS_COLORS[$state] ?? 'gray')
                    ->sortable(),
                TextColumn::make('payment_ref')
                    ->label('Payment Ref')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('snap_token')
                    ->label('Snap Token')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('paid_at')
                    ->since()
                    ->isoDateTimeTooltip()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->since()
                    ->isoDateTimeTooltip()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->since()
                    ->isoDateTimeTooltip()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', direction: 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(Order::STATUSES),
                SelectFilter::make('user')
                    ->relationship('user', 'username')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                self::markPaidAction(),
                // self::refundAction(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function markPaidAction(): Action
    {
        return Action::make('markPaid')
            ->label('Mark paid')
            ->icon(Heroicon::OutlinedCheckCircle)
            ->color('success')
            ->visible(fn (Order $record): bool => $record->status === 'pending')
            ->requiresConfirmation()
            ->modalDescription('Game dalam order ini akan masuk ke koleksi user.')
            ->successNotificationTitle('Order ditandai sebagai paid')
            ->action(function (Order $record, Action $action): void {
                $record->update(['status' => 'paid']);
                $action->success();
            });
    }

    public static function refundAction(): Action
    {
        return Action::make('refund')
            ->label('Refund')
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->color('danger')
            ->visible(fn (Order $record): bool => $record->status === 'paid')
            ->requiresConfirmation()
            ->modalDescription('Order akan ditandai refunded dan game-nya dihapus dari koleksi user.')
            ->successNotificationTitle('Order di-refund')
            ->action(function (Order $record, Action $action): void {
                $record->update(['status' => 'refunded']);
                $action->success();
            });
    }
}
