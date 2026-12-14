<?php

namespace App\Support;

use App\Models\Game;
use App\Models\GameImage;
use Illuminate\Support\Facades\Storage;

class PublicImage
{
    public static function deleteIfUnused(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $stillUsed = Game::where('cover_image_path', $path)->exists()
            || GameImage::where('image_path', $path)->exists();

        if ($stillUsed) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}