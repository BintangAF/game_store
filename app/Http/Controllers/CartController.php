<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Game;
use App\Models\Order;
use App\Services\OrderFulfillment;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = auth()->user()->cart()->with('game.categories')->latest()->get();

        return view('cart.index', [
            'items' => $items,
            'total' => static::total($items),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['game_id' => ['required', 'exists:games,game_id']]);
        $user = auth()->user();

        if (GameController::userOwns($user->user_id, $data['game_id'])) {
            return back()->with('status', 'You already own this game.');
        }

        OrderFulfillment::expireStale($user->user_id);

        $hasPendingOrder = Order::query()
            ->where('user_id', $user->user_id)
            ->where('status', 'pending')
            ->whereHas('items', fn ($query) => $query->where('game_id', $data['game_id']))
            ->exists();

        if ($hasPendingOrder) {
            return back()->with('status', 'This game already has a pending order.');
        }

        if (static::unitPrice(Game::findOrFail($data['game_id'])) <= 0) {
            return back()->with('status', 'This game is free. Use the Claim button to add it to your collection.');
        }

        Cart::firstOrCreate(['user_id' => $user->user_id, 'game_id' => $data['game_id']]);

        return back()->with('status', 'Added to cart.');
    }

    public function destroy(Game $game)
    {
        auth()->user()->cart()->where('game_id', $game->game_id)->delete();

        return back()->with('status', 'Removed from cart.');
    }

    public function clear()
    {
        auth()->user()->cart()->delete();

        return back()->with('status', 'Cart cleared.');
    }

    /** Harga satu game dalam rupiah bulat (sudah termasuk diskon bila ada). Dipakai keranjang, order, dan Midtrans. */
    public static function unitPrice(Game $game): int
    {
        $price = (float) $game->game_price;
        $discount = $game->discount_percent ?? null;

        return (int) round($discount ? $price * (100 - $discount) / 100 : $price);
    }

    /** Total rupiah (jumlah harga bulat tiap game, sama persis dengan gross_amount di Midtrans). */
    public static function total($items): float
    {
        return (float) $items->sum(fn ($item) => static::unitPrice($item->game));
    }
}
