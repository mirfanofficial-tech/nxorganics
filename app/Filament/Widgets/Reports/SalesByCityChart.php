<?php

namespace App\Filament\Widgets\Reports;

use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class SalesByCityChart extends ChartWidget
{
    use InteractsWithPageFilters, ReportRange;

    protected static ?string $heading = 'Revenue by city (top 8)';
    protected static ?string $maxHeight = '280px';
    protected static ?string $pollingInterval = null;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $rows = $this->ordersInRange()->where('status', '!=', 'cancelled')
            ->selectRaw("COALESCE(NULLIF(city, ''), 'Unknown') as c, SUM(total) as t")->groupBy('c')->orderByDesc('t')->limit(8)->get();

        return [
            'labels' => $rows->pluck('c')->all(),
            'datasets' => [['label' => 'Revenue (Rs)', 'data' => $rows->pluck('t')->map(fn ($v) => (float) $v)->all(), 'backgroundColor' => '#0B8A44', 'borderRadius' => 6]],
        ];
    }

    protected function getOptions(): array
    {
        return ['indexAxis' => 'y', 'plugins' => ['legend' => ['display' => false]]];
    }
}
