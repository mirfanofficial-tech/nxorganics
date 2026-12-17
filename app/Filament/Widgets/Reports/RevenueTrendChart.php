<?php

namespace App\Filament\Widgets\Reports;

use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class RevenueTrendChart extends ChartWidget
{
    use InteractsWithPageFilters, ReportRange;

    protected static ?string $heading = 'Revenue & orders over time';
    protected int|string|array $columnSpan = 'full';
    protected static ?string $maxHeight = '320px';
    protected static ?string $pollingInterval = null;

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $start = $this->rangeStart();
        $end = $this->rangeEnd();
        $monthly = $start->diffInDays($end) > 92;
        $fmt = $monthly ? 'Y-m' : 'Y-m-d';

        $rows = $this->ordersInRange()->where('status', '!=', 'cancelled')->get(['created_at', 'total'])->groupBy(fn ($o) => $o->created_at->format($fmt));

        $labels = []; $revenue = []; $orders = [];
        $cursor = $monthly ? $start->copy()->startOfMonth() : $start->copy();
        while ($cursor <= $end) {
            $key = $cursor->format($fmt);
            $labels[] = $monthly ? $cursor->format('M Y') : $cursor->format('d M');
            $revenue[] = (float) ($rows[$key] ?? collect())->sum('total');
            $orders[] = ($rows[$key] ?? collect())->count();
            $monthly ? $cursor->addMonth() : $cursor->addDay();
        }

        return [
            'labels' => $labels,
            'datasets' => [
                ['label' => 'Revenue (Rs)', 'data' => $revenue, 'borderColor' => '#0B8A44', 'backgroundColor' => 'rgba(11,138,68,0.12)', 'fill' => true, 'tension' => 0.35, 'pointRadius' => 2, 'yAxisID' => 'y'],
                ['label' => 'Orders', 'data' => $orders, 'borderColor' => '#FF5000', 'backgroundColor' => '#FF5000', 'tension' => 0.35, 'pointRadius' => 2, 'yAxisID' => 'y1'],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'interaction' => ['mode' => 'index', 'intersect' => false],
            'scales' => [
                'y' => ['beginAtZero' => true, 'position' => 'left'],
                'y1' => ['beginAtZero' => true, 'position' => 'right', 'grid' => ['drawOnChartArea' => false], 'ticks' => ['precision' => 0]],
            ],
        ];
    }
}
