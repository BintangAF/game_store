<?php

namespace App\Console\Commands;

use App\Models\Game;
use App\Models\GameImage;
use App\Support\Thumbnail;
use Illuminate\Console\Command;

class GenerateThumbnails extends Command
{
    protected $signature = 'images:thumbnails';

    protected $description = 'Buat thumbnail kecil untuk cover dan screenshot yang sudah ada';

    public function handle(): int
    {
        if (! function_exists('imagecreatefromstring')) {
            $this->error('Ekstensi PHP GD belum aktif.');

            return self::FAILURE;
        }

        $count = 0;

        Game::query()->whereNotNull('cover_image_path')->pluck('cover_image_path')
            ->each(function (string $path) use (&$count): void {
                Thumbnail::make($path, ['shot', 'card']);
                $count++;
            });

        GameImage::query()->whereNotNull('image_path')->pluck('image_path')
            ->each(function (string $path) use (&$count): void {
                Thumbnail::make($path, ['shot']);
                $count++;
            });

        $this->info("Selesai memproses {$count} gambar.");

        return self::SUCCESS;
    }
}
