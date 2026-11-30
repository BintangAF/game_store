<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id');
            $table->foreignId('game_id');
            $table->decimal('price_at_purchase', 10, 2);
            $table->timestamps();
            $table->foreign('game_id', 'order_items_game_id')->references('game_id')->on('games')->cascadeOnDelete();
            $table->foreign('order_id', 'order_items_order_id')->references('order_id')->on('orders')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
