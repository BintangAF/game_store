<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id');
            $table->foreignId('tag_id');
            $table->timestamps();
            $table->foreign('game_id', 'game_tag_game_id')->references('game_id')->on('games')->cascadeOnDelete();
            $table->foreign('tag_id', 'game_tag_tag_id')->references('tag_id')->on('tags')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_tag');
    }
};
