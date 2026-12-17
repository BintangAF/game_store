<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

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
