<?php

namespace App\Models;

use App\Support\PublicAsset;
use App\Support\Thumbnail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('game_images')]
#[Fillable(['game_id', 'image_path', 'sort_order'])]
#[Guarded(['id'])]
class GameImage extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(function (GameImage $image) {
            if ($image->wasRecentlyCreated || $image->wasChanged('image_path')) {
                Thumbnail::make($image->image_path, ['shot']);
            }
        });

        static::updated(function (GameImage $image) {
            if ($image->wasChanged('image_path')) {
                PublicAsset::deleteIfUnused($image->getOriginal('image_path'));
            }
        });

        static::deleted(function (GameImage $image) {
            PublicAsset::deleteIfUnused($image->image_path);
        });
    }

    public function thumbUrl(): ?string
    {
        return Thumbnail::url($this->image_path, 'shot');
    }

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
}
