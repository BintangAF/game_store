<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class ProfitPerMonthChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Keuntungan per Bulan';

    protected ?string $description = 'Total order lunas selama 12 bulan terakhir, sebelum biaya operasional.';

    protected function getData(): array
    {
        $statistics = MonthlyOrderStatistics::paidRevenue();

        return [
            'datasets' => [
                [
                    'label' => 'Keuntungan',
                    'data' => $statistics['values'],
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $statistics['labels'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
