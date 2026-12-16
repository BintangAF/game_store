<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\RelationManagers\GamesOwnedRelationManager;
use App\Models\Game;
use App\Models\Library;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class GamesOwnedRelationManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_games_owned_lists_library_games_including_free_claims(): void
    {
        $adminRole = Role::create(['role_name' => 'admin']);
        $userRole = Role::create(['role_name' => 'user']);
        $admin = User::factory()->create(['role_id' => $adminRole->role_id]);
        $user = User::factory()->create(['role_id' => $userRole->role_id]);

        $ownedGame = $this->createGame('Owned from library');
        Library::create([
            'user_id' => $user->user_id,
            'game_id' => $ownedGame->game_id,
            'order_id' => null,
        ]);

        $unownedGame = $this->createGame('Order item only');
        $order = Order::create([
            'user_id' => $user->user_id,
            'total_amount' => 10000,
            'status' => 'paid',
        ]);
        OrderItem::create([
            'order_id' => $order->order_id,
            'game_id' => $unownedGame->game_id,
            'price_at_purchase' => 10000,
        ]);

        Livewire::actingAs($admin, 'admin')
            ->test(GamesOwnedRelationManager::class, [
                'ownerRecord' => $user,
                'pageClass' => EditUser::class,
            ])
            ->assertSee('Games owned')
            ->assertSee('Owned from library')
            ->assertSee('Free claim')
            ->assertDontSee('Order item only');
    }

    private function createGame(string $title): Game
    {
        return Game::create([
            'game_title' => $title,
            'game_price' => 10000,
            'game_desc' => 'Test game description.',
            'release_date' => now()->toDateString(),
            'system_requirements' => 'Test requirements',
            'developer_name' => 'Test developer',
            'publisher_name' => 'Test publisher',
        ]);
    }
}
