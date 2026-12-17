<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['banner_video_path', 'gallery_video_path'] as $column) {
            if (Schema::hasColumn('games', $column)) {
                DB::table('games')
                    ->whereNull('preview_video_path')
                    ->whereNotNull($column)
                    ->update(['preview_video_path' => DB::raw($column)]);
            }
        }
    }

    public function down(): void
    {
    }
};
