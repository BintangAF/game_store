<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_os', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id');
            $table->foreignId('os_id');
            $table->timestamps();
            $table->foreign('game_id', 'game_os_game_id')->references('game_id')->on('games')->cascadeOnDelete();
            $table->foreign('os_id', 'game_tag_os_id')->references('os_id')->on('operating_systems')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_os');
    }
};
