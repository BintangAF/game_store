<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom video dipakai galeri dan carousel (Game::$fillable, view gallery/featured-carousel) tetapi
     * belum dibuat oleh migration mana pun. Aman dijalankan di database yang kolomnya sudah ada.
     */
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            if (! Schema::hasColumn('games', 'preview_video_path')) {
                $table->string('preview_video_path', 255)->nullable()->after('cover_image_path');
            }
            if (! Schema::hasColumn('games', 'banner_video_path')) {
                $table->string('banner_video_path', 255)->nullable()->after('preview_video_path');
            }
            if (! Schema::hasColumn('games', 'gallery_video_path')) {
                $table->string('gallery_video_path', 255)->nullable()->after('banner_video_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            if (Schema::hasColumn('games', 'banner_video_path')) {
                $table->dropColumn('banner_video_path');
            }
            if (Schema::hasColumn('games', 'preview_video_path')) {
                $table->dropColumn('preview_video_path');
            }
            if (Schema::hasColumn('games', 'gallery_video_path')) {
                $table->dropColumn('gallery_video_path');
            }
        });
    }
};
