<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Game;
use App\Models\Library;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Satu-satunya tempat yang mengubah status order dan mengisi/mencabut library.
 * Semua method aman dipanggil berulang (idempotent): webhook, cek status, dan tombol kembali dari Midtrans
 * bisa datang bersamaan tanpa membuat library ganda.
 */
class OrderFulfillment
{
    /** Order pending yang tidak dibayar sampai batas ini dianggap gagal (harus > MidtransService::EXPIRY_MINUTES). */
    public const PENDING_TTL_MINUTES = 120;

    /** Pembayaran diterima: order paid, game masuk library, keranjang dan wishlist dibersihkan. */
    public static function markPaid(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $locked = Order::query()->whereKey($order->order_id)->lockForUpdate()->firstOrFail();

            if ($locked->status === 'refunded') {
                return $locked;
            }

            // Uang sudah masuk: boleh dari pending maupun failed (mis. order dibatalkan lokal tapi VA tetap dibayar)
            if ($locked->status !== 'paid') {
                $locked->forceFill(['status' => 'paid', 'paid_at' => now(), 'snap_token' => null])->save();
            }

            $gameIds = OrderItem::where('order_id', $locked->order_id)->pluck('game_id');

            foreach ($gameIds as $gameId) {
                Library::firstOrCreate(
                    ['user_id' => $locked->user_id, 'game_id' => $gameId],
                    ['order_id' => $locked->order_id],
                );
            }

            Cart::where('user_id', $locked->user_id)->whereIn('game_id', $gameIds)->delete();
            Wishlist::where('user_id', $locked->user_id)->whereIn('game_id', $gameIds)->delete();

            return $locked->refresh();
        });
    }

    /** Pembayaran gagal/dibatalkan/kedaluwarsa: order failed, library TIDAK diisi. Hanya berlaku untuk order pending. */
    public static function markFailed(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $locked = Order::query()->whereKey($order->order_id)->lockForUpdate()->firstOrFail();

            if ($locked->status === 'pending') {
                $locked->forceFill(['status' => 'failed', 'snap_token' => null])->save();
            }

            return $locked->refresh();
        });
    }

    /** Uang dikembalikan: order refunded dan game dari order ini dicabut dari library. */
    public static function markRefunded(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $locked = Order::query()->whereKey($order->order_id)->lockForUpdate()->firstOrFail();

            if ($locked->status === 'paid') {
                $locked->forceFill(['status' => 'refunded'])->save();
                Library::where('order_id', $locked->order_id)->delete();
            }

            return $locked->refresh();
        });
    }

    /** Klaim game gratis: dibuat order paid senilai 0 (tercatat di riwayat transaksi) + masuk library. */
    public static function claimFree(User $user, Game $game): Order
    {
        return DB::transaction(function () use ($user, $game) {
            $order = Order::create([
                'user_id' => $user->user_id,
                'total_amount' => 0,
                'status' => 'pending',
                'payment_method' => 'free',
            ]);

            OrderItem::create([
                'order_id' => $order->order_id,
                'game_id' => $game->game_id,
                'price_at_purchase' => 0,
            ]);

            return static::markPaid($order);
        });
    }

    /** Order pending yang sudah lewat batas waktu dianggap gagal. */
    public static function expireStale(?int $userId = null): int
    {
        return Order::where('status', 'pending')
            ->where('created_at', '<', now()->subMinutes(self::PENDING_TTL_MINUTES))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->update(['status' => 'failed', 'snap_token' => null]);
    }

    /**
     * Isi tabel libraries dari order paid yang sudah ada (data lama / hasil seed). Aman dijalankan berulang.
     */
    public static function backfillLibraries(): void
    {
        if (! Schema::hasTable('libraries')) {
            return;
        }

        $rows = DB::table('order_items')
            ->join('orders', 'orders.order_id', '=', 'order_items.order_id')
            ->where('orders.status', 'paid')
            ->groupBy('orders.user_id', 'order_items.game_id')
            ->select('orders.user_id', 'order_items.game_id', DB::raw('MIN(orders.order_id) as order_id'), DB::raw('MIN(orders.created_at) as created_at'))
            ->get();

        foreach ($rows->chunk(500) as $chunk) {
            DB::table('libraries')->insertOrIgnore($chunk->map(fn ($r) => [
                'user_id' => $r->user_id,
                'game_id' => $r->game_id,
                'order_id' => $r->order_id,
                'created_at' => $r->created_at ?? now(),
                'updated_at' => $r->created_at ?? now(),
            ])->values()->all());
        }
    }
}
