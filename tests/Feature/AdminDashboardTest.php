<?php

namespace Tests\Feature;

use App\Filament\Widgets\DashboardStatsOverview;
use App\Filament\Widgets\LatestOrdersTable;
use App\Filament\Widgets\MonthlyOrderStatistics;
use App\Filament\Widgets\OrdersPerMonthChart;
use App\Filament\Widgets\ProfitPerMonthChart;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_statistics_charts_and_recent_orders(): void
    {
        $role = Role::create(['role_name' => 'admin']);
        $admin = User::factory()->create(['role_id' => $role->role_id]);

        Order::create([
            'user_id' => $admin->user_id,
            'total_amount' => 125000,
            'status' => 'paid',
        ]);

        $this->actingAs($admin, 'admin')->get('/admin')->assertOk();

        $widgets = array_values(Filament::getWidgets());

        $this->assertContains(DashboardStatsOverview::class, $widgets);
        $this->assertContains(ProfitPerMonthChart::class, $widgets);
        $this->assertContains(OrdersPerMonthChart::class, $widgets);
        $this->assertContains(LatestOrdersTable::class, $widgets);

        Livewire::actingAs($admin, 'admin');

        Livewire::test(DashboardStatsOverview::class)
            ->assertSee('Keuntungan bulan ini')
            ->assertSee('Rp 125.000')
            ->assertSee('User baru bulan ini');
        Livewire::test(ProfitPerMonthChart::class)->assertSee('Keuntungan per Bulan');
        Livewire::test(OrdersPerMonthChart::class)->assertSee('Order per Bulan');
        Livewire::test(LatestOrdersTable::class)
            ->assertSee('Order terbaru')
            ->assertSee('125.000');
    }

    public function test_monthly_order_statistics_include_only_paid_revenue_but_all_orders(): void
    {
        $role = Role::create(['role_name' => 'customer']);
        $user = User::factory()->create(['role_id' => $role->role_id]);

        Order::create([
            'user_id' => $user->user_id,
            'total_amount' => 125000,
            'status' => 'paid',
        ]);

        Order::create([
            'user_id' => $user->user_id,
            'total_amount' => 75000,
            'status' => 'refunded',
        ]);

        $revenue = MonthlyOrderStatistics::paidRevenue();
        $orders = MonthlyOrderStatistics::orderCounts();
        $currentMonthIndex = array_key_last($revenue['values']);

        $this->assertSame(125000.0, $revenue['values'][$currentMonthIndex]);
        $this->assertSame(2.0, $orders['values'][$currentMonthIndex]);
    }
}
