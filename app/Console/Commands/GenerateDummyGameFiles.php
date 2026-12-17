<?php

namespace App\Console\Commands;

use App\Models\Game;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class GenerateDummyGameFiles extends Command
{
    protected $signature = 'games:dummy-files
        {--only= : Proses satu game saja (slug)}
        {--force : Buat ulang file dummy walau file sudah ada}';

    protected $description = 'Buat file zip dummy per game di storage private dan isi game_file_path';

    private const DIRECTORY = 'games/files';

    public function handle(): int
    {
        if (! class_exists(ZipArchive::class)) {
            $this->error('Ekstensi PHP zip belum aktif. Aktifkan extension=zip di php.ini (atau minta hosting mengaktifkannya).');

            return self::FAILURE;
        }

        $disk = Storage::disk('local');
        $disk->makeDirectory(self::DIRECTORY);

        $force = (bool) $this->option('force');
        $games = Game::query()
            ->when($this->option('only'), fn ($q, $slug) => $q->where('slug', $slug))
            ->orderBy('game_id')
            ->get();

        if ($games->isEmpty()) {
            $this->warn('Tidak ada game yang cocok.');

            return self::SUCCESS;
        }

        $created = 0;
        $skipped = 0;

        foreach ($games as $game) {
            $path = $game->game_file_path ?: self::DIRECTORY.'/'.$game->slug.'.zip';

            if (! $force && $disk->exists($path)) {
                $skipped++;

                continue;
            }

            if (! $this->makeZip($disk->path($path), $game)) {
                $this->error("Gagal membuat zip untuk {$game->game_title}");

                continue;
            }

            if ($game->game_file_path !== $path) {
                // Query builder biasa supaya event model (hapus file lama, thumbnail) tidak ikut jalan.
                DB::table('games')->where('game_id', $game->game_id)->update(['game_file_path' => $path]);
            }

            $created++;
        }

        $this->info("{$created} file dummy dibuat, {$skipped} dilewati (sudah ada).");

        return self::SUCCESS;
    }

    private function makeZip(string $absolutePath, Game $game): bool
    {
        @mkdir(dirname($absolutePath), 0775, true);

        $zip = new ZipArchive;

        if ($zip->open($absolutePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return false;
        }

        $zip->addFromString('README.txt', 'projek pbp');

        return $zip->close();
    }
}