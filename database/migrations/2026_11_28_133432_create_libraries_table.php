<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('libraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained(
                    table: 'users',
                    column: 'user_id',
                    indexName: 'libraries_user_id'
                )
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('game_id')
                ->constrained(
                    table: 'games',
                    column: 'game_id',
                    indexName: 'libraries_game_id'
                )
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('order_id')
                ->nullable()
                ->constrained(
                    table: 'orders',
                    column: 'order_id',
                    indexName: 'libraries_order_id'
                )
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'game_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libraries');
    }
};
