<?php

namespace App\Console\Commands;

use App\Models\Game;
use App\Models\GameImage;
use Illuminate\Console\Command;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Impor massal aset (cover, banner, video, screenshot) ke 200 game sekaligus.
 *
 * Struktur folder yang diharapkan (satu folder per game):
 *
 *   assets/
 *     the-witcher-3-wild-hunt/        <- nama folder = slug ATAU judul game ATAU game_id
 *       cover.jpg                     <- nama file diawali "cover"
 *       banner.jpg                    <- nama file diawali "banner" (opsional)
 *       trailer.mp4                   <- file .mp4 apa saja (opsional)
 *       gallery/screenshot_01.jpg ... <- semua gambar lain di folder game (subfolder apa pun)
 *
 * Contoh:
 *   php artisan games:import-assets /path/ke/assets --dry-run
 *   php artisan games:import-assets /path/ke/assets
 *   php artisan games:import-assets /path/ke/assets --only=the-witcher-3-wild-hunt
 */
class ImportGameAssets extends Command
{
    protected $signature = 'games:import-assets
        {dir : Folder induk yang berisi satu subfolder per game}
        {--dry-run : Hanya tampilkan apa yang akan dilakukan, tanpa menyalin/mengubah apa pun}
        {--only= : Proses satu game saja (slug, judul, atau game_id)}
        {--fuzzy : Cocokkan juga nama folder yang hanya sebagian (mis. "Skyrim" -> "The Elder Scrolls V: Skyrim"), hanya bila kandidatnya tepat satu}
        {--map= : File CSV pemetaan manual: nama_folder,game_id (tanpa header)}';

    protected $description = 'Impor cover, banner, video, dan screenshot untuk banyak game sekaligus dari satu folder';

    private const IMAGE_EXT = ['jpg', 'jpeg', 'png', 'webp'];

    private const VIDEO_EXT = ['mp4'];

    public function handle(): int
    {
        $root = rtrim((string) $this->argument('dir'), '/\\');

        if (! is_dir($root)) {
            $this->error("Folder tidak ditemukan: {$root}");

            return self::FAILURE;
        }

        $dry = (bool) $this->option('dry-run');
        $only = $this->option('only') ? Str::slug((string) $this->option('only')) : null;

        $games = Game::all();
        $bySlug = $games->keyBy(fn (Game $g) => Str::slug($g->slug));
        $byTitle = $games->keyBy(fn (Game $g) => Str::slug($g->game_title));
        $byId = $games->keyBy(fn (Game $g) => (string) $g->game_id);
        $byCompact = $games->keyBy(fn (Game $g) => $this->compact($g->game_title));

        $map = $this->loadMap($this->option('map'));
        $fuzzy = (bool) $this->option('fuzzy');

        $matched = [];
        $unmatched = [];

        foreach (glob($root.'/*', GLOB_ONLYDIR) ?: [] as $folder) {
            $name = basename($folder);
            $key = Str::slug($name);

            if ($only !== null && $key !== $only && ! $this->matches($only, $games, $key)) {
                continue;
            }

            $game = $bySlug[$key] ?? $byTitle[$key] ?? $byId[$name] ?? $byCompact[$this->compact($name)] ?? null;

            if (! $game && isset($map[$key])) {
                $game = $byId[(string) $map[$key]] ?? $bySlug[Str::slug((string) $map[$key])] ?? null;
            }

            if (! $game && $fuzzy) {
                $game = $this->fuzzyMatch($games, $key);

                if ($game) {
                    $this->comment("  ~ \"{$name}\" dicocokkan longgar ke \"{$game->game_title}\"");
                }
            }

            if (! $game) {
                $unmatched[] = $name;

                continue;
            }

            if (isset($matched[$game->game_id])) {
                $this->warn("  ! \"{$name}\" juga cocok ke \"{$game->game_title}\" yang sudah diproses, dilewati.");

                continue;
            }

            $matched[$game->game_id] = true;
            $this->processGame($game, $folder, $dry);
        }

        if ($only === null) {
            $missing = $games->reject(fn (Game $g) => isset($matched[$g->game_id]));
            $this->newLine();
            $this->info(count($matched).' game diproses'.($dry ? ' (dry-run, tidak ada yang diubah)' : '').'.');

            if ($unmatched) {
                $this->warn(count($unmatched).' folder tidak cocok dengan game mana pun: '.implode(', ', array_slice($unmatched, 0, 15)).(count($unmatched) > 15 ? ' ...' : ''));
            }

            if ($missing->isNotEmpty()) {
                $this->warn($missing->count().' game belum punya folder aset: '.$missing->pluck('game_title')->take(15)->implode(', ').($missing->count() > 15 ? ' ...' : ''));
            }
        }

        return self::SUCCESS;
    }

    /** Cocok bila nama folder utuh ada di dalam judul game ("Skyrim" -> "The Elder Scrolls V: Skyrim ..."), kandidat harus tepat satu. */
    private function fuzzyMatch($games, string $key): ?Game
    {
        if (strlen($key) < 5) {
            return null;
        }

        $candidates = $games->filter(
            fn (Game $g) => str_contains('-'.Str::slug($g->game_title).'-', '-'.$key.'-')
        );

        return $candidates->count() === 1 ? $candidates->first() : null;
    }

    private function compact(string $value): string
    {
        return str_replace('-', '', Str::slug($value));
    }

    private function loadMap(?string $file): array
    {
        $map = [];

        if (! $file || ! is_file($file)) {
            return $map;
        }

        $h = fopen($file, 'r');
        while (($row = fgetcsv($h)) !== false) {
            if (count($row) >= 2 && trim($row[0]) !== '') {
                $map[Str::slug($row[0])] = trim($row[1]);
            }
        }
        fclose($h);

        return $map;
    }

    private function matches(string $only, $games, string $folderKey): bool
    {
        $game = $games->first(fn (Game $g) => in_array($only, [Str::slug($g->slug), Str::slug($g->game_title), (string) $g->game_id], true));

        return $game && in_array($folderKey, [Str::slug($game->slug), Str::slug($game->game_title), (string) $game->game_id], true);
    }

    private function processGame(Game $game, string $folder, bool $dry): void
    {
        $files = $this->listFiles($folder);
        $images = array_filter($files, fn ($f) => in_array($this->ext($f), self::IMAGE_EXT, true));
        $videos = array_values(array_filter($files, fn ($f) => in_array($this->ext($f), self::VIDEO_EXT, true)));

        $cover = $this->firstStartingWith($images, 'cover');
        $banner = $this->firstStartingWith($images, 'banner');
        $shots = array_values(array_filter($images, fn ($f) => $f !== $cover && $f !== $banner));
        usort($shots, 'strnatcasecmp');
        $shots = array_slice($shots, 0, 20);
        $video = $videos[0] ?? null;

        $this->line(sprintf(
            '%s  cover:%s banner:%s video:%s screenshots:%d',
            $game->game_title,
            $cover ? 'ya' : '-',
            $banner ? 'ya' : '-',
            $video ? 'ya' : '-',
            count($shots)
        ));

        if ($dry) {
            return;
        }

        $slug = $game->slug;
        $update = [];

        if ($cover) {
            $update['cover_image_path'] = $this->store($cover, 'games/covers', "{$slug}-cover");
        }

        if ($banner) {
            $update['banner_image_path'] = $this->store($banner, 'games/banners', "{$slug}-banner");
        }

        if ($video) {
            $update['preview_video_path'] = $this->store($video, 'games/videos/previews', "{$slug}-preview");
        }

        if ($update) {
            $game->update($update);
        }

        if ($shots) {
            $game->gameImages()->get()->each->delete();

            foreach ($shots as $i => $file) {
                GameImage::create([
                    'game_id' => $game->game_id,
                    'image_path' => $this->store($file, 'games/screenshots', "{$slug}-".($i + 1)),
                    'sort_order' => $i,
                ]);
            }
        }
    }

    /** Salin file ke disk "public" (streaming, aman untuk video besar). */
    private function store(string $source, string $directory, string $basename): string
    {
        $name = $basename.'.'.$this->ext($source);

        return Storage::disk('public')->putFileAs($directory, new File($source), $name);
    }

    private function listFiles(string $folder): array
    {
        $out = [];
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($folder, \FilesystemIterator::SKIP_DOTS));

        foreach ($it as $file) {
            if ($file->isFile()) {
                $out[] = $file->getPathname();
            }
        }

        sort($out, SORT_NATURAL | SORT_FLAG_CASE);

        return $out;
    }

    private function firstStartingWith(array $files, string $prefix): ?string
    {
        foreach ($files as $f) {
            if (str_starts_with(strtolower(basename($f)), $prefix)) {
                return $f;
            }
        }

        return null;
    }

    private function ext(string $file): string
    {
        return strtolower(pathinfo($file, PATHINFO_EXTENSION));
    }
}
