<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Library;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InactiveGameCollectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_collection_displays_owned_games_even_when_inactive(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $game = Game::factory()->create(['is_active' => false]);

        Library::create([
            'user_id' => $user->user_id,
            'game_id' => $game->game_id,
        ]);

        $this->actingAs($user)
            ->get(route('collection'))
            ->assertOk()
            ->assertSee($game->game_title);
    }
}
