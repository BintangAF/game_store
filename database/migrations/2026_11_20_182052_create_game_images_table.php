<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_images', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->tinyInteger('sort_order')->default(0);
            $table->foreignId('game_id');
            $table->timestamps();
            $table->foreign('game_id', 'game_images_game_id')->references('game_id')->on('games')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_images');
    }
};
