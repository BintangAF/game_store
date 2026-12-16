<?php

namespace Tests\Feature;

use App\Filament\Resources\Games\Pages\ListGames;
use App\Models\Game;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class GameActivationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_activate_and_deactivate_a_game_from_the_table(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::where('role_name', 'admin')->value('role_id'),
        ]);
        $game = Game::create([
            'game_title' => 'Activation Test',
            'game_price' => 10000,
            'game_desc' => 'A game used to test activation.',
            'release_date' => now()->toDateString(),
            'system_requirements' => 'Test requirements',
            'developer_name' => 'Test developer',
            'publisher_name' => 'Test publisher',
            'is_active' => false,
        ]);

        Livewire::actingAs($admin, 'admin')
            ->test(ListGames::class)
            ->assertTableActionVisible('activate', $game)
            ->assertTableActionHidden('unactivate', $game)
            ->callTableAction('activate', $game)
            ->assertTableActionHidden('activate', $game)
            ->assertTableActionVisible('unactivate', $game)
            ->callTableAction('unactivate', $game);

        $this->assertFalse($game->refresh()->is_active);
    }
}
