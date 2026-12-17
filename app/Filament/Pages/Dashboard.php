<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

/** The home dashboard. Widgets are listed explicitly so the Sales Reports widgets stay on their own page. */
class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\StatsOverviewWidget::class,
            \App\Filament\Widgets\ChartWidget::class,
            \App\Filament\Widgets\OrderStatusChart::class,
            \App\Filament\Widgets\LowStockWidget::class,
            \App\Filament\Widgets\LatestOrdersWidget::class,
        ];
    }
}
