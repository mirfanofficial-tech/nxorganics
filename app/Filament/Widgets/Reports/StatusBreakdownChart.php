<?php

namespace App\Filament\Widgets\Reports;

use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class StatusBreakdownChart extends ChartWidget
{
    use InteractsWithPageFilters, ReportRange;

    protected static ?string $heading = 'Orders by status';
    protected static ?string $maxHeight = '280px';
    protected static ?string $pollingInterval = null;

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $map = ['pending' => '#FF5000', 'confirmed' => '#0B8A44', 'packed' => '#8B5CF6', 'shipped' => '#3B82F6', 'delivered' => '#052118', 'cancelled' => '#EF4444'];
        $counts = $this->ordersInRange()->selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');

        return [
            'labels' => collect($map)->keys()->map(fn ($s) => ucfirst($s))->all(),
            'datasets' => [['data' => collect($map)->keys()->map(fn ($s) => (int) ($counts[$s] ?? 0))->all(), 'backgroundColor' => array_values($map), 'borderWidth' => 0]],
        ];
    }

    protected function getOptions(): array
    {
        return ['cutout' => '68%', 'plugins' => ['legend' => ['position' => 'bottom']], 'scales' => ['x' => ['display' => false], 'y' => ['display' => false]]];
    }
}
