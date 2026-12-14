<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class OrdersPerMonthChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Order per Bulan';

    protected ?string $description = 'Jumlah order dari semua status selama 12 bulan terakhir.';

    protected function getData(): array
    {
        $statistics = MonthlyOrderStatistics::orderCounts();

        return [
            'datasets' => [
                [
                    'label' => 'Order',
                    'data' => $statistics['values'],
                    'backgroundColor' => '#f59e0b',
                ],
            ],
            'labels' => $statistics['labels'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
