<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\RelationManagers\GamesOwnedRelationManager;
use App\Filament\Resources\Users\RelationManagers\OrdersRelationManager;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use App\Support\ForeignKeyConstraint;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\QueryException;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $recordTitleAttribute = 'username';

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function deleteAction(): DeleteAction
    {
        return DeleteAction::make()
            ->using(fn (User $record): bool => static::deleteUserRecord($record))
            ->failureNotificationTitle('User tidak dapat dihapus')
            ->failureNotificationBody('User masih memiliki order. Hapus order terkait terlebih dahulu.');
    }

    public static function deleteUserRecord(User $record): bool
    {
        if ($record->orders()->exists()) {
            return false;
        }

        try {
            return (bool) $record->delete();
        } catch (QueryException $exception) {
            if (! ForeignKeyConstraint::causedBy($exception)) {
                throw $exception;
            }

            return false;
        }
    }

    public static function getRelations(): array
    {
        return [
            OrdersRelationManager::class,
            GamesOwnedRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
