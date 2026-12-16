<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Library;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\MidtransService;
use App\Services\OrderFulfillment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Alur: Cart -> payment (pilih metode) -> review -> store (buat order pending + Snap token)
 *       -> status (popup Midtrans) -> webhook/cek status menentukan paid atau failed.
 * Keranjang dikosongkan saat order berhasil dibuat; pembayaran gagal atau dibatalkan tidak mengembalikan isinya.
 */
class CheckoutController extends Controller
{
    /** Snap token dibuat ulang bila sudah lebih tua dari ini (masa berlaku asli: MidtransService::EXPIRY_MINUTES). */
    private const TOKEN_REFRESH_MINUTES = 45;

    private bool $removedFromCart = false;

    public function payment(Request $request)
    {
        $user = auth()->user();
        $items = $this->cartItems($user);

        if ($items->isEmpty()) {
            return $this->emptyCart();
        }

        return view('checkout.payment', [
            'items' => $items,
            'total' => CartController::total($items),
            'methods' => MidtransService::METHODS,
            'selected' => $this->methodCode($request->query('payment_method')),
            'buyer' => (object) ['name' => $user->username, 'email' => $user->email],
        ]);
    }

    public function review(Request $request)
    {
        $items = $this->cartItems(auth()->user());

        if ($items->isEmpty()) {
            return $this->emptyCart();
        }

        $code = $this->methodCode($request->query('payment_method'));

        return view('checkout.review', [
            'items' => $items,
            'total' => CartController::total($items),
            'method' => (object) ['code' => $code, 'label' => MidtransService::methodLabel($code)],
        ]);
    }

    /** Buat order pending dari isi keranjang + Snap token, lalu buka halaman status (popup Midtrans). */
    public function store(Request $request)
    {
        $data = $request->validate([
            'payment_method' => ['required', Rule::in(array_keys(MidtransService::METHODS))],
            'agree' => ['accepted'],
        ], ['agree.accepted' => 'Please confirm your order before paying.']);

        $user = auth()->user();
        $items = $this->cartItems($user);

        if ($items->isEmpty()) {
            return $this->emptyCart();
        }

        // Pakai ulang order pending yang isinya sama (cegah order dobel bila tombol ditekan berulang)
        $wanted = $items->pluck('game_id')->map(fn ($id) => (int) $id)->sort()->values()->all();
        $order = Order::with('items')
            ->where('user_id', $user->user_id)
            ->where('status', 'pending')
            ->where('created_at', '>=', now()->subMinutes(MidtransService::EXPIRY_MINUTES - 5))
            ->get()
            ->first(fn ($o) => $o->items->pluck('game_id')->map(fn ($id) => (int) $id)->sort()->values()->all() === $wanted);

        $created = false;
        if (! $order) {
            $created = true;
            $order = DB::transaction(function () use ($user, $items, $data) {
                $order = Order::create([
                    'user_id' => $user->user_id,
                    'total_amount' => CartController::total($items),
                    'status' => 'pending',
                    'payment_method' => $data['payment_method'],
                ]);

                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id' => $order->order_id,
                        'game_id' => $item->game_id,
                        'price_at_purchase' => CartController::unitPrice($item->game),
                    ]);
                }

                Cart::where('user_id', $user->user_id)->delete();

                return $order;
            });
        } else {
            Cart::where('user_id', $user->user_id)->delete();
        }

        try {
            if ($created || ! $order->snap_token || $order->payment_method !== $data['payment_method']) {
                $this->preparePayment($order, $data['payment_method']);
            }
        } catch (\Throwable $e) {
            report($e);

            // Order yang baru dibuat dibatalkan agar tidak menggantung; keranjang sudah dikosongkan bersama order
            if ($created) {
                OrderFulfillment::markFailed($order);
            }

            return redirect()->route('checkout.review', ['payment_method' => $data['payment_method']])
                ->withErrors(['payment' => 'We could not reach the payment service. Please try again in a moment.']);
        }

        return redirect()->route('checkout.status', ['order' => $order->order_id, 'pay' => 1]);
    }

    /** Status order. Selama pending, status dicek langsung ke Midtrans (cadangan bila webhook belum masuk). */
    public function status(Request $request)
    {
        $order = $this->ownOrder($request->query('order'));

        if ($order->status === 'pending') {
            OrderFulfillment::expireStale($order->user_id);
            $order->refresh();
        }

        if ($order->status === 'pending') {
            $order = $this->syncWithMidtrans($order);
        }

        // Token hampir kedaluwarsa: buat yang baru supaya tombol "Pay now" tetap berfungsi
        if ($order->status === 'pending' && $this->tokenIsStale($order)) {
            try {
                $this->preparePayment($order, (string) $order->payment_method);
            } catch (\Throwable $e) {
                report($e);
            }
            $order->refresh();
        }

        $order->load('items.game');

        return view('checkout.status', [
            'order' => $order,
            'snapToken' => $order->status === 'pending' ? $order->snap_token : null,
            'snapUrl' => MidtransService::snapJsUrl(),
            'clientKey' => config('services.midtrans.client_key'),
            'autoPay' => $request->boolean('pay'),
            'methodLabel' => MidtransService::methodLabel($order->payment_method),
        ]);
    }

    /** Dipanggil JavaScript di halaman status tiap beberapa detik selama order pending. */
    public function sync(Request $request)
    {
        $order = $this->ownOrder($request->query('order'));

        if ($order->status === 'pending') {
            OrderFulfillment::expireStale($order->user_id);
            $order->refresh();
        }
        if ($order->status === 'pending') {
            $order = $this->syncWithMidtrans($order);
        }

        return response()->json(['status' => $order->status]);
    }

    /** Pembeli membatalkan order yang belum dibayar. */
    public function cancel(Request $request)
    {
        $order = $this->ownOrder($request->input('order'));

        if ($order->status !== 'pending') {
            return redirect()->route('checkout.status', ['order' => $order->order_id]);
        }

        MidtransService::cancelRemote($order->payment_ref);
        OrderFulfillment::markFailed($order);

        return redirect()->route('cart')->with('status', 'Order #'.$order->order_id.' was cancelled.');
    }

    // ---------------------------------------------------------------- helpers

    private function ownOrder($id): Order
    {
        return Order::where('user_id', auth()->user()->user_id)->findOrFail($id);
    }

    private function methodCode($code): string
    {
        return array_key_exists((string) $code, MidtransService::METHODS) ? (string) $code : 'qris';
    }

    private function emptyCart()
    {
        return redirect()->route('cart')->with('status', $this->removedFromCart
            ? 'The games in your cart are inactive, already owned, or free to claim, so they were removed.'
            : 'Your cart is empty.');
    }

    /**
     * Isi keranjang yang valid untuk dibayar. Game yang sudah dimiliki, gratis (harus di-claim),
     * atau sudah tidak aktif dikeluarkan dari keranjang agar tidak masuk ke order.
     */
    private function cartItems($user)
    {
        $items = $user->cart()->with('game')->get();

        $ownedIds = Library::where('user_id', $user->user_id)
            ->whereIn('game_id', $items->pluck('game_id'))
            ->pluck('game_id')
            ->map(fn ($id) => (int) $id);

        $remove = $items->filter(fn ($item) => ! $item->game
            || ! $item->game->is_active
            || $ownedIds->contains((int) $item->game_id)
            || CartController::unitPrice($item->game) <= 0);

        if ($remove->isNotEmpty()) {
            Cart::where('user_id', $user->user_id)->whereIn('game_id', $remove->pluck('game_id'))->delete();
            $this->removedFromCart = true;
            session()->now('status', 'Some games were removed from your cart (inactive, already owned, or free to claim).');
            $removedIds = $remove->pluck('game_id')->map(fn ($id) => (int) $id);
            $items = $items->reject(fn ($item) => $removedIds->contains((int) $item->game_id))->values();
        }

        return $items;
    }

    /** Minta Snap token baru dan simpan di order. Token/transaksi lama dibatalkan setelah yang baru berhasil dibuat. */
    private function preparePayment(Order $order, string $method): void
    {
        $oldRef = $order->payment_ref;

        [$ref, $token] = MidtransService::createSnapToken($order, $method);

        $order->forceFill(['payment_method' => $method, 'payment_ref' => $ref, 'snap_token' => $token])->save();

        if ($oldRef) {
            MidtransService::cancelRemote($oldRef);
        }
    }

    private function tokenIsStale(Order $order): bool
    {
        return ! $order->snap_token
            || $order->updated_at->lt(now()->subMinutes(self::TOKEN_REFRESH_MINUTES));
    }

    private function syncWithMidtrans(Order $order): Order
    {
        if (! $order->payment_ref) {
            return $order;
        }

        $status = MidtransService::fetchStatus($order->payment_ref);

        return $status ? MidtransService::applyStatus($order, $status) : $order;
    }
}
