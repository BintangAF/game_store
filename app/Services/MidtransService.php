<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public const EXPIRY_MINUTES = 60;

    public const METHODS = [
        'qris' => [
            'label' => 'QRIS',
            'hint' => 'Scan with any e-wallet or mobile banking app',
            'snap' => ['other_qris'],
        ],
        'gopay' => [
            'label' => 'GoPay',
            'hint' => 'Pay with your GoPay balance',
            'snap' => ['gopay'],
        ],
        'shopeepay' => [
            'label' => 'ShopeePay',
            'hint' => 'Pay with your ShopeePay balance',
            'snap' => ['shopeepay'],
        ],
        'bank_transfer' => [
            'label' => 'Bank Transfer (Virtual Account)',
            'hint' => 'BCA, BNI, BRI, Permata, and other banks',
            'snap' => ['bca_va', 'bni_va', 'bri_va', 'permata_va', 'other_va', 'echannel'],
        ],
        'card' => [
            'label' => 'Credit / Debit Card',
            'hint' => 'Visa and Mastercard',
            'snap' => ['credit_card'],
        ],
        'other' => [
            'label' => 'Other methods',
            'hint' => 'See every method Midtrans offers',
            'snap' => null,
        ],
    ];

    public static function init(): void
    {
        Config::$serverKey = (string) config('services.midtrans.server_key');
        Config::$isProduction = filter_var(config('services.midtrans.is_production', false), FILTER_VALIDATE_BOOLEAN);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $verify = filter_var(config('services.midtrans.verify_ssl', false), FILTER_VALIDATE_BOOLEAN);
        if (! Config::$isProduction && ! $verify) {
            Config::$curlOptions = [
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_HTTPHEADER => [],
            ];
        }
    }

    public static function snapJsUrl(): string
    {
        return filter_var(config('services.midtrans.is_production', false), FILTER_VALIDATE_BOOLEAN)
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public static function methodLabel(?string $code): string
    {
        if (! $code) {
            return '-';
        }

        return self::METHODS[$code]['label'] ?? match ($code) {
            'free' => 'Free (claimed)',
            'dana' => 'DANA',
            'ovo' => 'OVO',
            'credit_card' => 'Credit / Debit Card',
            default => Str::headline($code),
        };
    }

    public static function normalizeType(?string $type): ?string
    {
        return match ($type) {
            null, '' => null,
            'credit_card' => 'card',
            'bank_transfer', 'echannel' => 'bank_transfer',
            default => Str::limit($type, 25, ''),
        };
    }

    public static function createSnapToken(Order $order, string $methodCode): array
    {
        static::init();
        $order->loadMissing(['items.game', 'user']);

        $ref = 'GS-'.$order->order_id.'-'.time();

        $items = $order->items->map(fn ($item) => [
            'id' => (string) $item->game_id,
            'price' => (int) round((float) $item->price_at_purchase),
            'quantity' => 1,
            'name' => Str::limit($item->game?->game_title ?? 'Game #'.$item->game_id, 50, ''),
        ])->values()->all();

        $params = [
            'transaction_details' => [
                'order_id' => $ref,
                'gross_amount' => (int) round((float) $order->total_amount),
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $order->user->username,
                'email' => $order->user->email,
            ],
            'expiry' => ['unit' => 'minutes', 'duration' => self::EXPIRY_MINUTES],
            'callbacks' => ['finish' => route('checkout.status', ['order' => $order->order_id])],
        ];

        $enabled = self::METHODS[$methodCode]['snap'] ?? null;
        if ($enabled) {
            $params['enabled_payments'] = $enabled;
        }

        return [$ref, Snap::getSnapToken($params)];
    }

    public static function fetchStatus(string $ref): ?object
    {
        static::init();

        try {
            $result = Transaction::status($ref);

            return is_object($result) ? $result : (object) $result;
        } catch (\Throwable $e) {
            if (! str_contains($e->getMessage(), '404')) {
                Log::warning('Midtrans: gagal membaca status transaksi', ['ref' => $ref, 'error' => $e->getMessage()]);
            }

            return null;
        }
    }

    public static function cancelRemote(?string $ref): void
    {
        if (! $ref) {
            return;
        }
        static::init();

        try {
            Transaction::cancel($ref);
        } catch (\Throwable $e) {
        }
    }

    public static function verifySignature(array $payload): bool
    {
        $expected = hash('sha512',
            ($payload['order_id'] ?? '').($payload['status_code'] ?? '').($payload['gross_amount'] ?? '').config('services.midtrans.server_key'));

        return hash_equals($expected, (string) ($payload['signature_key'] ?? ''));
    }

    public static function applyStatus(Order $order, array|object $payload): Order
    {
        $data = (array) $payload;
        $status = (string) ($data['transaction_status'] ?? '');
        $fraud = $data['fraud_status'] ?? null;

        if (isset($data['gross_amount']) && abs((float) $data['gross_amount'] - (float) $order->total_amount) >= 1) {
            Log::warning('Midtrans: nominal tidak cocok dengan order', [
                'order_id' => $order->order_id,
                'gross_amount' => $data['gross_amount'],
                'total_amount' => (string) $order->total_amount,
            ]);

            return $order;
        }

        $type = static::normalizeType($data['payment_type'] ?? null);
        if ($type && $order->payment_method !== 'free' && $order->payment_method !== $type) {
            $order->forceFill(['payment_method' => $type])->save();
        }

        return match (true) {
            $status === 'settlement',
            $status === 'capture' && ($fraud === null || $fraud === 'accept') => OrderFulfillment::markPaid($order),
            in_array($status, ['deny', 'cancel', 'expire', 'failure'], true) => OrderFulfillment::markFailed($order),
            in_array($status, ['refund', 'partial_refund', 'chargeback', 'partial_chargeback'], true) => OrderFulfillment::markRefunded($order),
            default => $order->refresh(),
        };
    }
}
