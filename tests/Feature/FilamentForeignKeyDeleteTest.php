<?php

namespace Tests\Feature;

use App\Filament\Resources\Games\Pages\ListGames;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Game;
use App\Models\Library;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentForeignKeyDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_game_delete_is_blocked_when_order_or_library_records_reference_it(): void
    {
        $admin = $this->createAdmin();
        $owner = User::factory()->create(['role_id' => Role::where('role_name', 'user')->value('role_id')]);
        $gameInOrder = Game::factory()->create();
        $gameInLibrary = Game::factory()->create();
        $order = Order::create([
            'user_id' => $owner->user_id,
            'total_amount' => 10000,
            'status' => 'paid',
        ]);
        OrderItem::create([
            'order_id' => $order->order_id,
            'game_id' => $gameInOrder->game_id,
            'price_at_purchase' => 10000,
        ]);
        Library::create([
            'user_id' => $owner->user_id,
            'game_id' => $gameInLibrary->game_id,
            'order_id' => $order->order_id,
        ]);

        Livewire::actingAs($admin, 'admin')
            ->test(ListGames::class)
            ->callTableAction('delete', $gameInOrder)
            ->callTableAction('delete', $gameInLibrary);

        $this->assertDatabaseHas('games', ['game_id' => $gameInOrder->game_id]);
        $this->assertDatabaseHas('games', ['game_id' => $gameInLibrary->game_id]);
    }

    public function test_user_delete_is_blocked_when_orders_reference_it_in_single_and_bulk_actions(): void
    {
        $admin = $this->createAdmin();
        $user = User::factory()->create(['role_id' => Role::where('role_name', 'user')->value('role_id')]);
        Order::create([
            'user_id' => $user->user_id,
            'total_amount' => 10000,
            'status' => 'pending',
        ]);

        Livewire::actingAs($admin, 'admin')
            ->test(ListUsers::class)
            ->callTableAction('delete', $user)
            ->callTableBulkAction('delete', [$user]);

        $this->assertDatabaseHas('users', ['user_id' => $user->user_id]);
    }

    public function test_deleting_order_cascades_items_and_keeps_library_with_null_order_id(): void
    {
        $admin = $this->createAdmin();
        $owner = User::factory()->create(['role_id' => Role::where('role_name', 'user')->value('role_id')]);
        $game = Game::factory()->create();
        $order = Order::create([
            'user_id' => $owner->user_id,
            'total_amount' => 10000,
            'status' => 'paid',
        ]);
        $item = OrderItem::create([
            'order_id' => $order->order_id,
            'game_id' => $game->game_id,
            'price_at_purchase' => 10000,
        ]);
        $library = Library::create([
            'user_id' => $owner->user_id,
            'game_id' => $game->game_id,
            'order_id' => $order->order_id,
        ]);

        Livewire::actingAs($admin, 'admin')
            ->test(ListOrders::class)
            ->callTableAction('delete', $order);

        $this->assertDatabaseMissing('orders', ['order_id' => $order->order_id]);
        $this->assertDatabaseMissing('order_items', ['id' => $item->id]);
        $this->assertDatabaseHas('libraries', ['id' => $library->id, 'order_id' => null]);
    }

    private function createAdmin(): User
    {
        $this->seed(RoleSeeder::class);

        return User::factory()->create([
            'role_id' => Role::where('role_name', 'admin')->value('role_id'),
        ]);
    }
}
