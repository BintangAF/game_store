<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Menerima notifikasi pembayaran dari server Midtrans (POST /midtrans/notification).
 * Inilah jalur utama yang menentukan sukses/gagalnya pembayaran, tidak bergantung pada browser pembeli.
 */
class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        $payload = $request->json()->all() ?: $request->all();

        if (! MidtransService::verifySignature($payload)) {
            Log::warning('Midtrans: notifikasi ditolak (signature tidak valid)', ['order_id' => $payload['order_id'] ?? null]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $ref = (string) ($payload['order_id'] ?? '');
        $order = Order::where('payment_ref', $ref)->first();

        // Pembayaran untuk token lama (sudah diganti): cocokkan lewat id order di dalam "GS-{id}-{waktu}"
        if (! $order && preg_match('/^GS-(\d+)-/', $ref, $m)) {
            $order = Order::find((int) $m[1]);
        }

        if (! $order) {
            // 200 supaya Midtrans tidak mengulang kirim (mis. tombol "Test notification" di dashboard)
            return response()->json(['message' => 'Order not found, ignored']);
        }

        MidtransService::applyStatus($order, $payload);

        return response()->json(['message' => 'OK']);
    }
}
