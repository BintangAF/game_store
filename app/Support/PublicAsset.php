<?php

namespace App\Support;

use App\Models\Game;
use App\Models\GameImage;
use Illuminate\Support\Facades\Storage;

class PublicAsset
{
    public static function deleteGameFileIfUnused(?string $path): void
    {
        if (blank($path) || Game::where('game_file_path', $path)->exists()) {
            return;
        }

        Storage::disk('local')->delete($path);
    }

    public static function deleteIfUnused(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $stillUsed = Game::query()
            ->where(function ($query) use ($path): void {
                $query->where('cover_image_path', $path)
                    ->orWhere('banner_image_path', $path)
                    ->orWhere('banner_video_path', $path)
                    ->orWhere('preview_video_path', $path)
                    ->orWhere('gallery_video_path', $path);
            })
            ->exists()
            || GameImage::where('image_path', $path)->exists();

        if ($stillUsed) {
            return;
        }

        Storage::disk('public')->delete($path);
        Thumbnail::delete($path);
    }
}
