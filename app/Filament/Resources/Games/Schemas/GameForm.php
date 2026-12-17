<?php

namespace App\Filament\Resources\Games\Schemas;

use App\Support\PublicAsset;
use Closure;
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
    private const MAX_IMAGE_KB = 6144;

    private const MAX_VIDEO_KB = 204800;

    private static function imageUpload(string $name, string $label, string $directory, string $ratio, int $width, int $height, int $previewHeight = 180): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->image()
            ->imageAspectRatio($ratio)
            ->automaticallyCropImagesToAspectRatio()
            ->automaticallyResizeImagesMode('cover')
            ->automaticallyResizeImagesToWidth((string) $width)
            ->automaticallyResizeImagesToHeight((string) $height)
            ->automaticallyUpscaleImagesWhenResizing(false)
            ->imageEditor()
            ->imageEditorAspectRatioOptions([$ratio])
            ->imagePreviewHeight((string) $previewHeight)
            ->deletable()
            ->deleteUploadedFileUsing(self::deleteAsset())
            ->openable()
            ->maxSize(self::MAX_IMAGE_KB);
    }

    private static function videoUpload(string $name, string $label, string $directory, string $help): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->helperText($help)
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->acceptedFileTypes(['video/mp4'])
            ->deletable()
            ->deleteUploadedFileUsing(self::deleteAsset())
            ->openable()
            ->maxSize(self::MAX_VIDEO_KB);
    }

    private static function deleteAsset(): Closure
    {
        return static function ($file): void {
            if (is_string($file)) {
                PublicAsset::deleteIfUnused($file);
            }
        };
    }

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
                Section::make('Gambar')
                    ->description('Gambar dipotong otomatis ke rasio yang dibutuhkan. Thumbnail kecil dibuat otomatis, tidak perlu diunggah.')
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'lg' => 2])
                    ->schema([
                        self::imageUpload('cover_image_path', 'Cover (kartu, tooltip, detail)', 'games/covers', '16:9', 1920, 1080)
                            ->helperText('Rasio 16:9, disarankan 1920×1080 px atau lebih. Gambar lebih kecil tetap diterima, tapi tampil kurang tajam.'),
                        self::imageUpload('banner_image_path', 'Banner (carousel beranda)', 'games/banners', '21:9', 2520, 1080)
                            ->helperText('Rasio 21:9, disarankan 2520×1080 px atau lebih. Opsional: bila kosong, banner memakai cover.'),
                    ]),
                Section::make('Video')
                    ->description('Satu video dipakai di banner (saat di-hover), tooltip, dan galeri. Kalau rasionya tidak cocok dengan tempatnya, video tampil utuh dengan bar hitam di sisinya, tanpa dipotong.')
                    ->columnSpanFull()
                    ->schema([
                        self::videoUpload('preview_video_path', 'Video', 'games/videos/previews', 'MP4 (H.264), disarankan 16:9 dan 1920×1080, tanpa suara lebih baik, maks. 200 MB.'),
                    ]),
                Section::make('Screenshots')
                    ->description('Tampil di galeri halaman game, sesuai urutan di sini. Rasio 16:9, disarankan 1920×1080 px atau lebih.')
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
                                self::imageUpload('image_path', 'Screenshot', 'games/screenshots', '16:9', 1920, 1080, 140)
                                    ->hiddenLabel()
                                    ->required(),
                            ]),
                    ]),
                FileUpload::make('game_file_path')
                    ->label('Game file')
                    ->disk('local')
                    ->directory('games/files')
                    ->acceptedFileTypes(['application/zip', 'application/x-zip-compressed'])
                    ->preserveFilenames()
                    ->deletable()
                    ->deleteUploadedFileUsing(self::deleteGameFile())
                    ->maxSize(2048), // 2 MB
            ]);
    }

    private static function deleteGameFile(): Closure
    {
        return static function ($file): void {
            if (is_string($file)) {
                PublicAsset::deleteGameFileIfUnused($file);
            }
        };
    }
}
