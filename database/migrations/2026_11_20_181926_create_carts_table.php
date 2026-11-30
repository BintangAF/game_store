<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id('cart_id');
            $table->foreignId('user_id');
            $table->foreignId('game_id');
            $table->timestamps();
            $table->unique(['user_id', 'game_id']);
            $table->foreign('user_id', 'carts_user_id')->references('user_id')->on('users')->cascadeOnDelete();
            $table->foreign('game_id', 'games_user_id')->references('game_id')->on('games')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
