<?php

namespace App\Filament\Resources\Libraries;

use App\Filament\Resources\Libraries\Pages\CreateLibrary;
use App\Filament\Resources\Libraries\Pages\EditLibrary;
use App\Filament\Resources\Libraries\Pages\ListLibraries;
use App\Filament\Resources\Libraries\Schemas\LibraryForm;
use App\Filament\Resources\Libraries\Tables\LibrariesTable;
use App\Models\Library;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class LibraryResource extends Resource
{
    protected static ?string $model = Library::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    public static function canEdit(Model $record): bool
    {
        return false;
    }
    
    public static function form(Schema $schema): Schema
    {
        return LibraryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LibrariesTable::configure($table);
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
            'index' => ListLibraries::route('/'),
            'create' => CreateLibrary::route('/create'),
            'edit' => EditLibrary::route('/{record}/edit'),
        ];
    }
}
