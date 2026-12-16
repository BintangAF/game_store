<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Library;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Menguji logika sukses/gagal pembayaran TANPA menghubungi Midtrans (webhook memakai signature palsu
 * yang dihitung dengan server key uji). Jalankan: php artisan test --filter=PaymentFlowTest
 */
class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    private const SERVER_KEY = 'SB-Mid-server-test-key';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        config(['services.midtrans.server_key' => self::SERVER_KEY]);
    }

    private function game(float $price): Game
    {
        return Game::factory()->create(['game_price' => $price, 'is_active' => true]);
    }

    /** Order pending berisi game-game ini, plus game yang sama di keranjang. */
    private function pendingOrder(User $user, Game ...$games): Order
    {
        $total = array_sum(array_map(fn (Game $g) => (int) $g->game_price, $games));
        $order = Order::create([
            'user_id' => $user->user_id,
            'total_amount' => $total,
            'status' => 'pending',
            'payment_method' => 'qris',
            'payment_ref' => 'GS-TEST-REF',
        ]);

        foreach ($games as $game) {
            OrderItem::create(['order_id' => $order->order_id, 'game_id' => $game->game_id, 'price_at_purchase' => (int) $game->game_price]);
            DB::table('carts')->insert(['user_id' => $user->user_id, 'game_id' => $game->game_id, 'created_at' => now(), 'updated_at' => now()]);
        }

        // ref mengikuti pola produksi supaya webhook menemukan order ini
        $order->forceFill(['payment_ref' => 'GS-'.$order->order_id.'-1700000000'])->save();

        return $order->refresh();
    }

    private function notification(Order $order, string $status, array $override = []): array
    {
        $gross = number_format((float) $order->total_amount, 2, '.', '');
        $payload = array_merge([
            'order_id' => $order->payment_ref,
            'transaction_status' => $status,
            'fraud_status' => 'accept',
            'payment_type' => 'qris',
            'status_code' => '200',
            'gross_amount' => $gross,
        ], $override);

        $payload['signature_key'] = $override['signature_key'] ?? hash('sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].self::SERVER_KEY);

        return $payload;
    }

    public function test_settlement_marks_order_paid_and_fills_library(): void
    {
        $user = User::factory()->create();
        $a = $this->game(50000);
        $b = $this->game(75000);
        $order = $this->pendingOrder($user, $a, $b);

        $this->postJson(route('midtrans.notification'), $this->notification($order, 'settlement'))->assertOk();

        $this->assertSame('paid', $order->refresh()->status);
        $this->assertNotNull($order->paid_at);
        $this->assertSame(2, Library::where('user_id', $user->user_id)->count());
        $this->assertSame(0, DB::table('carts')->where('user_id', $user->user_id)->count());
    }

    public function test_expired_or_denied_payment_cancels_order_and_adds_nothing(): void
    {
        foreach (['expire', 'deny', 'cancel', 'failure'] as $status) {
            $user = User::factory()->create();
            $order = $this->pendingOrder($user, $this->game(60000));

            $this->postJson(route('midtrans.notification'), $this->notification($order, $status))->assertOk();

            $this->assertSame('failed', $order->refresh()->status, "status $status");
            $this->assertSame(0, Library::where('user_id', $user->user_id)->count());
            $this->assertSame(1, DB::table('carts')->where('user_id', $user->user_id)->count(), 'keranjang tetap utuh');
        }
    }

    public function test_pending_notification_changes_nothing(): void
    {
        $user = User::factory()->create();
        $order = $this->pendingOrder($user, $this->game(60000));

        $this->postJson(route('midtrans.notification'), $this->notification($order, 'pending'))->assertOk();

        $this->assertSame('pending', $order->refresh()->status);
        $this->assertSame(0, Library::count());
    }

    public function test_invalid_signature_is_rejected(): void
    {
        $user = User::factory()->create();
        $order = $this->pendingOrder($user, $this->game(60000));

        $this->postJson(route('midtrans.notification'), $this->notification($order, 'settlement', ['signature_key' => 'palsu']))
            ->assertStatus(403);

        $this->assertSame('pending', $order->refresh()->status);
        $this->assertSame(0, Library::count());
    }

    public function test_wrong_amount_is_ignored(): void
    {
        $user = User::factory()->create();
        $order = $this->pendingOrder($user, $this->game(60000));

        $this->postJson(route('midtrans.notification'), $this->notification($order, 'settlement', ['gross_amount' => '1000.00']))->assertOk();

        $this->assertSame('pending', $order->refresh()->status);
        $this->assertSame(0, Library::count());
    }

    public function test_duplicate_settlement_is_idempotent(): void
    {
        $user = User::factory()->create();
        $order = $this->pendingOrder($user, $this->game(60000));
        $payload = $this->notification($order, 'settlement');

        $this->postJson(route('midtrans.notification'), $payload)->assertOk();
        $this->postJson(route('midtrans.notification'), $payload)->assertOk();

        $this->assertSame('paid', $order->refresh()->status);
        $this->assertSame(1, Library::where('user_id', $user->user_id)->count());
    }

    public function test_late_expire_never_downgrades_a_paid_order(): void
    {
        $user = User::factory()->create();
        $order = $this->pendingOrder($user, $this->game(60000));

        $this->postJson(route('midtrans.notification'), $this->notification($order, 'settlement'))->assertOk();
        $this->postJson(route('midtrans.notification'), $this->notification($order, 'expire'))->assertOk();

        $this->assertSame('paid', $order->refresh()->status);
        $this->assertSame(1, Library::count());
    }

    public function test_refund_removes_game_from_library(): void
    {
        $user = User::factory()->create();
        $order = $this->pendingOrder($user, $this->game(60000));

        $this->postJson(route('midtrans.notification'), $this->notification($order, 'settlement'))->assertOk();
        $this->postJson(route('midtrans.notification'), $this->notification($order, 'refund'))->assertOk();

        $this->assertSame('refunded', $order->refresh()->status);
        $this->assertSame(0, Library::count());
    }

    public function test_free_game_can_be_claimed_into_library_and_collection(): void
    {
        $user = User::factory()->create();
        $free = $this->game(0);

        $this->actingAs($user)->post(route('games.claim'), ['game_id' => $free->game_id])
            ->assertRedirect(route('collection'));

        $this->assertTrue(Library::where('user_id', $user->user_id)->where('game_id', $free->game_id)->exists());
        $this->assertSame('paid', Order::where('user_id', $user->user_id)->firstOrFail()->status);

        $this->actingAs($user)->get(route('collection'))->assertOk()->assertSee($free->game_title);
    }

    public function test_paid_game_cannot_be_claimed(): void
    {
        $user = User::factory()->create();
        $paid = $this->game(50000);

        $this->actingAs($user)->post(route('games.claim'), ['game_id' => $paid->game_id]);

        $this->assertSame(0, Library::count());
        $this->assertSame(0, Order::count());
    }

    public function test_free_game_is_not_added_to_cart(): void
    {
        $user = User::factory()->create();
        $free = $this->game(0);

        $this->actingAs($user)->post(route('cart.store'), ['game_id' => $free->game_id]);

        $this->assertSame(0, DB::table('carts')->count());
    }

    public function test_game_in_users_pending_order_cannot_be_added_to_cart(): void
    {
        $user = User::factory()->create();
        $game = $this->game(60000);
        $this->pendingOrder($user, $game);
        $user->cart()->delete();

        $this->actingAs($user)
            ->from(route('cart'))
            ->post(route('cart.store'), ['game_id' => $game->game_id])
            ->assertRedirect(route('cart'))
            ->assertSessionHas('status', 'This game already has a pending order.');

        $this->assertSame(0, $user->cart()->count());
    }

    public function test_pending_order_of_another_user_does_not_block_adding_game_to_cart(): void
    {
        $pendingUser = User::factory()->create();
        $cartUser = User::factory()->create();
        $game = $this->game(60000);
        $this->pendingOrder($pendingUser, $game);

        $this->actingAs($cartUser)
            ->post(route('cart.store'), ['game_id' => $game->game_id])
            ->assertSessionHas('status', 'Added to cart.');

        $this->assertSame(1, $cartUser->cart()->where('game_id', $game->game_id)->count());
    }

    public function test_reusing_pending_checkout_order_clears_users_cart(): void
    {
        $user = User::factory()->create();
        $game = $this->game(60000);
        $order = $this->pendingOrder($user, $game);
        $order->forceFill(['snap_token' => 'existing-snap-token'])->save();

        $this->actingAs($user)
            ->post(route('checkout.store'), ['payment_method' => 'qris', 'agree' => true])
            ->assertRedirect(route('checkout.status', ['order' => $order->order_id, 'pay' => 1]));

        $this->assertSame(0, $user->cart()->count());
    }

    public function test_inactive_game_in_cart_is_removed_and_cannot_be_ordered(): void
    {
        $user = User::factory()->create();
        $game = $this->game(60000);
        $game->update(['is_active' => false]);
        DB::table('carts')->insert([
            'user_id' => $user->user_id,
            'game_id' => $game->game_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)
            ->post(route('checkout.store'), ['payment_method' => 'qris', 'agree' => true])
            ->assertRedirect(route('cart'))
            ->assertSessionHas('status', 'The games in your cart are inactive, already owned, or free to claim, so they were removed.');

        $this->assertSame(0, $user->cart()->count());
        $this->assertSame(0, Order::where('user_id', $user->user_id)->count());
    }

    public function test_inactive_games_are_excluded_when_ordering_other_active_cart_games(): void
    {
        $user = User::factory()->create();
        $activeGame = $this->game(60000);
        $inactiveGame = $this->game(40000);
        $order = $this->pendingOrder($user, $activeGame);
        $order->forceFill(['snap_token' => 'existing-snap-token'])->save();
        $inactiveGame->update(['is_active' => false]);
        DB::table('carts')->insert([
            'user_id' => $user->user_id,
            'game_id' => $inactiveGame->game_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)
            ->post(route('checkout.store'), ['payment_method' => 'qris', 'agree' => true])
            ->assertRedirect(route('checkout.status', ['order' => $order->order_id, 'pay' => 1]));

        $this->assertSame([$activeGame->game_id], $order->items()->pluck('game_id')->all());
        $this->assertSame(0, $user->cart()->count());
    }
}
