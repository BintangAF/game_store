<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Support\PublicImage;

#[Table('game_images')]
#[Fillable(['game_id', 'image_path', 'sort_order'])]
#[Guarded(['id'])]
class GameImage extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::updated(function (GameImage $image) {
            if ($image->wasChanged('image_path')) {
                PublicImage::deleteIfUnused($image->getOriginal('image_path'));
            }
        });

        static::deleted(function (GameImage $image) {
            PublicImage::deleteIfUnused($image->image_path);
        });
    }

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
}
