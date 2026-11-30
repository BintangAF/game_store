<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id');
            $table->foreignId('category_id');
            $table->timestamps();
            $table->foreign('category_id', 'game_category_category_id')->references('category_id')->on('categories')->cascadeOnDelete();
            $table->foreign('game_id', 'game_category_game_id')->references('game_id')->on('games')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_category');
    }
};
