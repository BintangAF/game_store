<?php

namespace App\Filament\Resources\Users\Tables;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar_path')
                    ->label('Avatar')
                    ->alt('User avatar')
                    ->disk('public')
                    ->imageHeight(50)
                    ->placeholder('User avatar'),
                TextColumn::make('username')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                // TextColumn::make('email_verified_at')
                //     ->since()
                //     ->isoDateTimeTooltip()
                //     ->sortable(),
                TextColumn::make('role.role_name'),
                TextColumn::make('orders_count')
                    ->label('Orders')
                    ->counts('orders')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('updated_at', direction: 'desc')
            ->filters([
                SelectFilter::make('role')
                    ->relationship('role', 'role_name'),
            ])
            ->recordActions([
                EditAction::make(),
                UserResource::deleteAction(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->using(function (DeleteBulkAction $action): void {
                            $action->getSelectedRecords()->each(function (User $record) use ($action): void {
                                if (! UserResource::deleteUserRecord($record)) {
                                    $action->reportBulkProcessingFailure(
                                        'foreign_key',
                                        'Sebagian user tidak dapat dihapus karena masih memiliki order.',
                                    );
                                }
                            });
                        }),
                ]),
            ]);
    }
}
