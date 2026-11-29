<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Menyimpan data toko (game, kategori, tag, OS, gambar, relasi) dari database yang sedang dipakai
 * ke database/seeders/data/store.json. File itu dibaca StoreDataSeeder, sehingga siapa pun yang
 * menjalankan `php artisan migrate:fresh --seed` (SQLite maupun MySQL) mendapat data yang sama.
 *
 * Pakai: php artisan store:export
 */
class ExportStoreData extends Command
{
    protected $signature = 'store:export';

    protected $description = 'Ekspor data toko ke database/seeders/data/store.json';

    /** Urutan penting: tabel induk dulu, baru tabel relasi. */
    public const TABLES = [
        'categories', 'tags', 'operating_systems', 'games',
        'game_category', 'game_tag', 'game_os', 'game_images',
    ];

    public function handle(): int
    {
        $data = [];
        foreach (self::TABLES as $table) {
            $data[$table] = DB::table($table)->get()->map(fn ($row) => (array) $row)->all();
            $this->line(sprintf('%-18s %d baris', $table, count($data[$table])));
        }

        File::ensureDirectoryExists(database_path('seeders/data'));
        File::put(
            database_path('seeders/data/store.json'),
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        $this->info('Tersimpan di database/seeders/data/store.json');

        return self::SUCCESS;
    }
}
