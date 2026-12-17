<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Mengisi ulang kolom games.game_desc dengan deskripsi bahasa Inggris yang lengkap.
 *
 * Data ada di database/seeders/data/game_descriptions.json, berbentuk { "Judul Game": "deskripsi" }.
 * Game dicocokkan lewat judul (game_title), jadi aman dipakai walaupun game_id di database berbeda.
 * Tulisan dipisah baris kosong: paragraf pertama dipakai sebagai ringkasan di halaman game.
 *
 * Jalankan sendiri kapan saja (aman diulang):
 *   php artisan db:seed --class=GameDescriptionSeeder
 */
class GameDescriptionSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/game_descriptions.json');

        if (! File::exists($path)) {
            $this->command?->warn('game_descriptions.json tidak ditemukan, dilewati.');

            return;
        }

        $descriptions = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);

        $updated = 0;
        $missing = [];

        DB::transaction(function () use ($descriptions, &$updated, &$missing) {
            foreach ($descriptions as $title => $description) {
                // Pakai query builder supaya event model (thumbnail, hapus file lama) tidak ikut jalan.
                $count = DB::table('games')
                    ->where('game_title', $title)
                    ->update(['game_desc' => $description, 'updated_at' => now()]);

                $count > 0 ? $updated += $count : $missing[] = $title;
            }
        });

        $this->command?->line(sprintf('%-18s %d game diperbarui', 'game_desc', $updated));

        if ($missing !== []) {
            $this->command?->warn('Judul tidak ada di database, dilewati: '.implode(', ', $missing));
        }
    }
}
