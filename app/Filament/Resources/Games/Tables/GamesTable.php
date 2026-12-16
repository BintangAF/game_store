<?php

namespace App\Filament\Resources\Games\Tables;

use App\Models\Game;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GamesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_image_path')
                    ->label('Cover')
                    ->disk('public')
                    ->imageHeight(50)
                    ->extraImgAttributes(['class' => 'rounded object-cover aspect-video w-auto']),
                TextColumn::make('game_title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('game_price')
                    ->label('Price')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('categories.category_name'),
                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
                TextColumn::make('created_at')
                    ->since()
                    ->isoDateTimeTooltip()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->since()
                    ->isoDateTimeTooltip()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('updated_at', direction: 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('activate')
                    ->label('Activate')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->action(function (Game $record): void {
                        $record->update(['is_active' => true]);
                    })
                    ->successNotificationTitle('Game activated')
                    ->visible(fn (Game $record): bool => ! $record->is_active),
                Action::make('unactivate')
                    ->label('Deactivate')
                    ->icon(Heroicon::OutlinedNoSymbol)
                    ->color('danger')
                    ->action(function (Game $record): void {
                        $record->update(['is_active' => false]);
                    })
                    ->successNotificationTitle('Game deactivated')
                    ->visible(fn (Game $record): bool => $record->is_active),
                DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete Game')                    
                    ->color('danger'),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
