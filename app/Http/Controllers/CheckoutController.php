<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class CheckoutController extends Controller
{
    private const METHODS = [
        'qris' => 'QRIS', 'dana' => 'Dana', 'ovo' => 'OVO', 'gopay' => 'GoPay',
        'bank_transfer' => 'Transfer Bank (Virtual Account)', 'card' => 'Visa / MasterCard',
    ];

    private function initMidtrans(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Bypass verifikasi SSL khusus untuk localhost Windows
        if (! Config::$isProduction) {
            Config::$curlOptions = [
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_HTTPHEADER => [],
            ];
        }
    }

    public function payment()
    {
        $user = auth()->user();

        return view('checkout.payment', [
            'paymentMethods' => self::METHODS,
            'buyer' => (object) ['name' => $user->username, 'email' => $user->email],
        ]);
    }

    public function review(Request $request)
    {
        $code = array_key_exists($request->query('payment_method'), self::METHODS) ? $request->query('payment_method') : 'qris';
        $items = auth()->user()->cart()->with('game')->get();

        return view('checkout.review', [
            'items' => $items,
            'total' => CartController::total($items),
            'paymentMethod' => (object) ['code' => $code, 'label' => self::METHODS[$code]],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'payment_method' => ['required', 'in:'.implode(',', array_keys(self::METHODS))],
            'agree' => ['accepted'],
        ]);
        $user = auth()->user();
        $items = $user->cart()->with('game')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart')->with('status', 'Keranjang kosong.');
        }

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
                    'price_at_purchase' => $item->game->game_price,
                ]);
            }

            Cart::where('user_id', $user->user_id)->delete();

            return $order;
        });

        // Minta Snap Token ke Midtrans
        $this->initMidtrans();
        $midtransOrderId = 'ORDER-' . $order->order_id . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => (int) round($order->total_amount),
            ],
            'customer_details' => [
                'first_name' => $user->username,
                'email' => $user->email,
            ],
            'callbacks' => [
                'finish' => route('checkout.status', [
                    'order' => $order->order_id,
                    'check_payment' => 1,
                ]),
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        // Simpan token & order_id Midtrans di session agar tidak perlu ubah tabel
        session([
            "midtrans_token_{$order->order_id}" => $snapToken,
            "midtrans_order_id_{$order->order_id}" => $midtransOrderId,
        ]);

        return redirect()->route('checkout.status', ['order' => $order->order_id]);
    }

    public function status(Request $request)
    {
        $order = Order::where('user_id', auth()->user()->user_id)->findOrFail($request->query('order'));
        $snapToken = session("midtrans_token_{$order->order_id}");
        $midtransOrderId = session("midtrans_order_id_{$order->order_id}");

        // Cek status pembayaran ke Midtrans jika user baru saja selesai bayar
        if ($request->query('check_payment') && $order->status === 'pending' && $midtransOrderId) {
            $this->initMidtrans();
            try {
                $status = Transaction::status($midtransOrderId);
                if (in_array($status->transaction_status, ['settlement', 'capture'])) {
                    $order->update(['status' => 'paid']);
                    session()->forget([
                        "midtrans_token_{$order->order_id}",
                        "midtrans_order_id_{$order->order_id}",
                    ]);
                    $snapToken = null;
                }
            } catch (\Exception $e) {
                // Abaikan jika transaksi belum selesai dibayar di Midtrans
            }
        }

        return view('checkout.status', [
            'order' => $order,
            'snapToken' => $snapToken,
        ]);
    }
}