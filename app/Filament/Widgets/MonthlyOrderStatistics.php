<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Carbon\CarbonImmutable;

class MonthlyOrderStatistics
{
    /**
     * @return array{labels: array<string>, values: array<float>}
     */
    public static function paidRevenue(): array
    {
        return self::aggregate(paidOnly: true);
    }

    /**
     * @return array{labels: array<string>, values: array<float>}
     */
    public static function orderCounts(): array
    {
        return self::aggregate(paidOnly: false);
    }

    /**
     * @return array{labels: array<string>, values: array<float>}
     */
    private static function aggregate(bool $paidOnly): array
    {
        $firstMonth = CarbonImmutable::now()->startOfMonth()->subMonths(11);
        $months = collect(range(0, 11))
            ->map(fn (int $offset): CarbonImmutable => $firstMonth->addMonths($offset));

        $bindings = [];
        $selects = [];

        foreach ($months as $index => $month) {
            $selects[] = 'COALESCE(SUM(CASE WHEN created_at >= ? AND created_at < ?'
                .($paidOnly ? " AND status = 'paid'" : '')
                .' THEN '.($paidOnly ? 'total_amount' : '1')
                ." ELSE 0 END), 0) AS month_{$index}";

            $bindings[] = $month->toDateTimeString();
            $bindings[] = $month->addMonth()->toDateTimeString();
        }

        $result = Order::query()
            ->selectRaw(implode(', ', $selects), $bindings)
            ->where('created_at', '>=', $firstMonth)
            ->where('created_at', '<', $months->last()->addMonth())
            ->first();

        return [
            'labels' => $months
                ->map(fn (CarbonImmutable $month): string => $month->locale(config('app.locale'))->translatedFormat('M Y'))
                ->all(),
            'values' => $months
                ->keys()
                ->map(fn (int $index): float => (float) ($result?->{"month_{$index}"} ?? 0))
                ->all(),
        ];
    }
}
