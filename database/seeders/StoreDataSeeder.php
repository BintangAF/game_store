<?php

namespace Database\Seeders;

use App\Console\Commands\ExportStoreData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Mengisi data toko dari database/seeders/data/store.json (dibuat oleh `php artisan store:export`).
 * ID asli dipertahankan supaya relasi tetap benar. Kolom yang tidak ada di tabel lokal diabaikan.
 */
class StoreDataSeeder extends Seeder
{
    public static function dataFile(): string
    {
        return database_path('seeders/data/store.json');
    }

    public static function available(): bool
    {
        return File::exists(self::dataFile());
    }

    public function run(): void
    {
        $data = json_decode(File::get(self::dataFile()), true, 512, JSON_THROW_ON_ERROR);

        foreach (ExportStoreData::TABLES as $table) {
            $columns = Schema::getColumnListing($table);

            $rows = array_map(
                fn (array $row) => array_intersect_key($row, array_flip($columns)),
                $data[$table] ?? []
            );

            foreach (array_chunk($rows, 100) as $chunk) {
                DB::table($table)->insert($chunk);
            }
        }
    }
}
