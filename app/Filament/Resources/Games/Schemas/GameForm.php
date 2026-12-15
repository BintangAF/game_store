<?php

namespace App\Filament\Resources\Games\Schemas;

use App\Support\PublicAsset;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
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
                    ->helperText('16:9, maks. 4 MB. Klik X untuk menghapus, atau unggah file baru untuk mengganti.')
                    ->disk('public')
                    ->directory('games/covers')
                    ->visibility('public')
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatioOptions([
                        null,
                        '16:10',
                        '16:9',
                    ])
                // ->imageAspectRatio('16:9')
                // ->automaticallyOpenImageEditorForAspectRatio()
                    ->imagePreviewHeight('180')
                    ->deletable()
                    ->deleteUploadedFileUsing(static function ($file): void {
                        if (is_string($file)) {
                            PublicAsset::deleteIfUnused($file);
                        }
                    })
                    ->openable()
                    ->maxSize(4096) // 4 MB
                    ->columnSpanFull(),
                FileUpload::make('banner_video_path')
                    ->label('Banner video')
                    ->helperText('maks. 50 MB. Klik X untuk menghapus, atau unggah file baru untuk mengganti.')
                    ->disk('public')
                    ->directory('games/videos/banners')
                    ->visibility('public')
                    ->acceptedFileTypes(['video/mp4'])
                    // ->preserveFilenames()
                    ->deletable()
                    ->deleteUploadedFileUsing(static function ($file): void {
                        if (is_string($file)) {
                            PublicAsset::deleteIfUnused($file);
                        }
                    })
                    ->openable()
                    ->maxSize(51200), // 50 MB
                // ->columnSpanFull(),
                FileUpload::make('preview_video_path')
                    ->label('Preview video')
                    ->helperText('maks. 50 MB. Klik X untuk menghapus, atau unggah file baru untuk mengganti.')
                    ->disk('public')
                    ->directory('games/videos/previews')
                    ->visibility('public')
                    ->acceptedFileTypes(['video/mp4'])
                    // ->preserveFilenames()
                    ->deletable()
                    ->deleteUploadedFileUsing(static function ($file): void {
                        if (is_string($file)) {
                            PublicAsset::deleteIfUnused($file);
                        }
                    })
                    ->openable()
                    ->maxSize(51200), // 50 MB
                // ->columnSpanFull(),
                FileUpload::make('gallery_video_path')
                    ->label('Gallery video')
                    ->helperText('maks. 50 MB. Klik X untuk menghapus, atau unggah file baru untuk mengganti.')
                    ->disk('public')
                    ->directory('games/videos/galleries')
                    ->visibility('public')
                    ->acceptedFileTypes(['video/mp4'])
                    // ->preserveFilenames()
                    ->deletable()
                    ->deleteUploadedFileUsing(static function ($file): void {
                        if (is_string($file)) {
                            PublicAsset::deleteIfUnused($file);
                        }
                    })
                    ->openable()
                    ->maxSize(51200) // 50 MB
                    ->columnSpanFull(),
                Section::make('Screenshots')
                    ->description('Tampil di galeri halaman game, sesuai urutan di sini.')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('gameImages')
                            ->hiddenLabel()
                            ->relationship('gameImages')
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->grid(['default' => 1, 'md' => 2, 'xl' => 3])
                            ->addActionLabel('Add screenshot')
                            ->maxItems(20)
                            ->schema([
                                FileUpload::make('image_path')
                                    ->hiddenLabel()
                                    ->required()
                                    ->disk('public')
                                    ->directory('games/screenshots')
                                    ->visibility('public')
                                    ->image()
                                    ->imageAspectRatio('16:9')
                                    ->automaticallyOpenImageEditorForAspectRatio()
                                    ->imagePreviewHeight('140')
                                    ->deleteUploadedFileUsing(static function ($file): void {
                                        if (is_string($file)) {
                                            PublicAsset::deleteIfUnused($file);
                                        }
                                    })
                                    ->openable()
                                    ->maxSize(4096),
                            ]),
                    ]),
                FileUpload::make('game_file_path')
                    ->label('Game file')
                    ->directory('games/files')
                    ->acceptedFileTypes(['application/zip', 'application/x-zip-compressed'])
                    ->preserveFilenames()
                    ->maxSize(2048), // 2 MB
            ]);
    }
}
