<?php

namespace App\Filament\Resources\Games;

use App\Filament\Resources\Games\Pages\CreateGame;
use App\Filament\Resources\Games\Pages\EditGame;
use App\Filament\Resources\Games\Pages\ListGames;
use App\Filament\Resources\Games\Schemas\GameForm;
use App\Filament\Resources\Games\Tables\GamesTable;
use App\Models\Game;
use App\Support\ForeignKeyConstraint;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\QueryException;

class GameResource extends Resource
{
    protected static ?string $model = Game::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPlay;

    protected static ?string $recordTitleAttribute = 'Game';

    public static function form(Schema $schema): Schema
    {
        return GameForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GamesTable::configure($table);
    }

    public static function deleteAction(): DeleteAction
    {
        return DeleteAction::make()
            ->using(function (Game $record): bool {
                if ($record->orderItems()->exists() || $record->libraries()->exists()) {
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
            })
            ->failureNotificationTitle('Game tidak dapat dihapus')
            ->failureNotificationBody('Game masih tercatat pada order atau library user. Hapus data terkait terlebih dahulu.');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGames::route('/'),
            'create' => CreateGame::route('/create'),
            'edit' => EditGame::route('/{record}/edit'),
        ];
    }
}
