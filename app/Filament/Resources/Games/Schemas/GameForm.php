<?php

namespace App\Filament\Resources\Games\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GameForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('game_title')
                    ->label('Title')
                    ->required()
                    ->maxLength(100)
                    ->trim(),
                TextInput::make('slug')->maxLength(150)->trim(),
                TextInput::make('game_price')
                    ->label('Price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                Select::make('categories')
                    ->relationship('categories', 'category_name')
                    ->multiple()
                    ->preload(),
                Select::make('tags')
                    ->relationship('tags', 'tag_name')
                    ->multiple()
                    ->preload(),
                DatePicker::make('release_date')
                    ->required()
                    ->native(false)
                    ->displayFormat('d/m/Y'),
                TextInput::make('developer_name')
                    ->label('Developer')
                    ->required()
                    ->maxLength(50)
                    ->trim(),
                TextInput::make('publisher_name')
                    ->label('Publisher')
                    ->required()
                    ->maxLength(50)
                    ->trim(),
                Toggle::make('is_active')
                    ->label('Active')
                    ->onColor('success')
                    ->offColor('danger')
                    ->default(true),
                Textarea::make('system_requirements')
                    ->required()
                    ->minLength(10)
                    ->maxLength(300)
                    ->columnSpanFull()
                    ->autosize()
                    ->trim(),
                Textarea::make('game_desc')
                    ->label('Description')
                    ->required()
                    ->minLength(10)
                    ->maxLength(3000)
                    ->columnSpanFull()
                    ->autosize()
                    ->trim(),
                FileUpload::make('cover_image_path')
                    ->label('Cover image')
                    ->disk('public')
                    ->directory('games/covers')
                    ->visibility('public')
                    ->image()
                    ->imageAspectRatio('16:9')
                    ->automaticallyOpenImageEditorForAspectRatio()
                    ->maxSize(4096), // 4 MB
                FileUpload::make('game_file_path')
                    ->label('Game file')
                    ->directory('games/files')
                    ->acceptedFileTypes(['application/zip', 'application/x-zip-compressed'])
                    ->preserveFilenames()
                    ->maxSize(2048), // 2 MB
            ]);
    }
}
