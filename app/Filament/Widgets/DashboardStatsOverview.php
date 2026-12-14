<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $monthStart = now()->startOfMonth();
        $nextMonth = $monthStart->copy()->addMonth();

        $ordersThisMonth = Order::query()
            ->where('created_at', '>=', $monthStart)
            ->where('created_at', '<', $nextMonth);

        $profit = (clone $ordersThisMonth)
            ->where('status', 'paid')
            ->sum('total_amount');

        $newUsers = User::query()
            ->where('created_at', '>=', $monthStart)
            ->where('created_at', '<', $nextMonth)
            ->count();

        $newOrders = (clone $ordersThisMonth)->count();

        return [
            Stat::make('Keuntungan bulan ini', 'Rp '.number_format((float) $profit, 0, ',', '.'))
                ->description('Total order lunas, sebelum biaya operasional')
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color('success'),
            Stat::make('User baru bulan ini', number_format($newUsers, 0, ',', '.'))
                ->description('Pengguna yang mendaftar bulan ini')
                ->descriptionIcon(Heroicon::OutlinedUserPlus)
                ->color('primary'),
            Stat::make('Order baru bulan ini', number_format($newOrders, 0, ',', '.'))
                ->description('Semua status order bulan ini')
                ->descriptionIcon(Heroicon::OutlinedShoppingBag)
                ->color('warning'),
        ];
    }
}
