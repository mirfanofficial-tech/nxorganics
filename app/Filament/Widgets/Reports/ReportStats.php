<?php

namespace App\Filament\Widgets\Reports;

use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as Base;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ReportStats extends Base
{
    use InteractsWithPageFilters, ReportRange;

    protected static ?string $pollingInterval = null;

    protected function getColumns(): int
    {
        return 3;
    }

    private function change(float $now, float $before): array
    {
        if ($before <= 0) return [$now > 0 ? 'New in this period' : 'No change', 'heroicon-m-minus', 'gray'];
        $pct = round(($now - $before) / $before * 100);
        return [($pct >= 0 ? '+' : '') . $pct . '% vs previous period', $pct >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down', $pct >= 0 ? 'success' : 'danger'];
    }

    protected function getStats(): array
    {
        $cur = $this->ordersInRange();
        $prev = $this->previousOrders();

        $orders = (clone $cur)->count();
        $ordersPrev = (clone $prev)->count();
        $revenue = (float) (clone $cur)->where('status', '!=', 'cancelled')->sum('total');
        $revenuePrev = (float) (clone $prev)->where('status', '!=', 'cancelled')->sum('total');
        $valid = (clone $cur)->where('status', '!=', 'cancelled')->count();
        $aov = $valid ? $revenue / $valid : 0;
        $delivered = (float) (clone $cur)->where('status', 'delivered')->sum('total');
        $cancelled = (clone $cur)->where('status', 'cancelled')->count();
        $discounts = (float) (clone $cur)->where('status', '!=', 'cancelled')->sum('discount');

        [$oTxt, $oIcon, $oCol] = $this->change($orders, $ordersPrev);
        [$rTxt, $rIcon, $rCol] = $this->change($revenue, $revenuePrev);

        return [
            Stat::make('Revenue', 'Rs ' . number_format($revenue))->description($rTxt)->descriptionIcon($rIcon)->color($rCol),
            Stat::make('Orders', number_format($orders))->description($oTxt)->descriptionIcon($oIcon)->color($oCol),
            Stat::make('Average order value', 'Rs ' . number_format($aov))->description($valid . ' valid orders')->color('primary'),
            Stat::make('Delivered revenue', 'Rs ' . number_format($delivered))->description('Completed and paid out')->color('success'),
            Stat::make('Cancelled orders', number_format($cancelled))->description($orders ? round($cancelled / $orders * 100) . '% of orders' : 'No orders')->color($cancelled ? 'danger' : 'gray'),
            Stat::make('Discounts given', 'Rs ' . number_format($discounts))->description('Coupons and manual discounts')->color('warning'),
        ];
    }
}
