<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Mengisi database dari file JSON di database/seeders/data/:
 *   store.json  katalog (role, kategori, tag, OS, game, gambar, relasi)
 *   demo.json   data contoh (user, pesanan, ulasan, wishlist, keranjang); dilewati bila SEED_DEMO=false
 *
 * Aman dijalankan di SQLite maupun MySQL, dan aman diulang: baris yang id-nya sudah ada diperbarui,
 * bukan digandakan. File JSON dibuat oleh `php artisan store:export`.
 */
class StoreDataSeeder extends Seeder
{
    /** Kolom kunci tiap tabel. Tabel yang tidak tercantum memakai "id". */
    private const KEYS = [
        'roles' => 'role_id',
        'categories' => 'category_id',
        'tags' => 'tag_id',
        'operating_systems' => 'os_id',
        'games' => 'game_id',
        'users' => 'user_id',
        'orders' => 'order_id',
        'reviews' => 'review_id',
        'wishlists' => 'wishlist_id',
        'carts' => 'cart_id',
    ];

    public function run(): void
    {
        $this->load('store.json');

        if (filter_var(env('SEED_DEMO', true), FILTER_VALIDATE_BOOLEAN)) {
            $this->load('demo.json');
        }
    }

    private function load(string $file): void
    {
        $path = database_path("seeders/data/{$file}");

        if (! File::exists($path)) {
            $this->command?->warn("{$file} tidak ditemukan, dilewati.");

            return;
        }

        $data = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);

        // Urutan tabel di dalam file sudah benar (induk dulu, baru relasi), jadi foreign key aman.
        foreach ($data as $table => $rows) {
            if ($rows === []) {
                continue;
            }

            if (! Schema::hasTable($table)) {
                $this->command?->warn("Tabel {$table} belum ada. Jalankan php artisan migrate dulu.");

                continue;
            }

            // Hanya kolom yang ada di database ini yang diisi, supaya skema yang sedikit berbeda tidak membuat error.
            $columns = Schema::getColumnListing($table);
            $key = self::KEYS[$table] ?? 'id';

            if (! in_array($key, $columns, true)) {
                $this->command?->warn("Tabel {$table} tidak punya kolom {$key}, dilewati.");

                continue;
            }

            $unknown = array_diff(array_keys($rows[0]), $columns);
            if ($unknown !== []) {
                $this->command?->warn("Tabel {$table}: kolom ".implode(', ', $unknown).' tidak ada di database ini, diabaikan. Jalankan migration terbaru.');
            }

            $rows = array_map(fn (array $row) => array_intersect_key($row, array_flip($columns)), $rows);
            $update = array_values(array_diff(array_keys($rows[0]), [$key]));

            // Batas jumlah parameter per query SQLite memaksa data dipotong per kelompok.
            $chunk = max(1, intdiv(900, count($rows[0])));

            DB::transaction(function () use ($table, $rows, $key, $update, $chunk) {
                foreach (array_chunk($rows, $chunk) as $part) {
                    DB::table($table)->upsert($part, [$key], $update);
                }
            });

            $this->command?->line(sprintf('%-18s %d baris', $table, count($rows)));
        }
    }
}
