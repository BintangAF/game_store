<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id('wishlist_id');
            $table->foreignId('user_id');
            $table->foreignId('game_id');
            $table->timestamps();
            $table->unique(['user_id', 'game_id']);
            $table->foreign('game_id', 'wishlists_game_id')->references('game_id')->on('games')->cascadeOnDelete();
            $table->foreign('user_id', 'wishlists_user_id')->references('user_id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
