<?php

namespace App\Filament\Resources\Roles;

use App\Filament\Resources\Roles\Pages\ManageRoles;
use App\Models\Role;
use App\Support\ForeignKeyConstraint;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\QueryException;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFingerPrint;

    protected static ?string $recordTitleAttribute = 'role_name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('role_name')
                    ->required()
                    ->unique()
                    ->maxLength(30)
                    ->trim(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('role_name')
            ->columns([
                TextColumn::make('role_name')
                    ->label('Name')
                    ->searchable(),
                TextColumn::make('users_count')
                    ->label('Users')
                    ->counts('users')
                    ->sortable(),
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
                DeleteAction::make()
                    ->using(fn (Role $record): bool => static::deleteRoleRecord($record))
                    ->failureNotificationTitle('Role tidak dapat dihapus')
                    ->failureNotificationBody('Role masih memiliki user. Hapus user terkait terlebih dahulu.'),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }

    public static function deleteRoleRecord(Role $record): bool
    {
        if ($record->users()->exists()) {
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
    
    public static function getPages(): array
    {
        return [
            'index' => ManageRoles::route('/'),
        ];
    }
}
