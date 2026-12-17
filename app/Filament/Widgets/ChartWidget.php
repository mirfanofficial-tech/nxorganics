<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget as BaseChartWidget;

class ChartWidget extends BaseChartWidget
{
    protected static ?string $heading = 'Orders & revenue (last 6 months)';
    protected static ?int $sort = 2;
    protected static ?string $maxHeight = '300px';
    protected int|string|array $columnSpan = 'full';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $orders = Order::where('created_at', '>=', $months->first())->where('status', '!=', 'cancelled')->get(['created_at', 'total'])
            ->groupBy(fn ($o) => $o->created_at->format('Y-m'));

        return [
            'labels' => $months->map(fn ($m) => $m->format('M Y'))->all(),
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => $months->map(fn ($m) => $orders->get($m->format('Y-m'), collect())->count())->all(),
                    'backgroundColor' => 'rgba(255, 80, 0, 0.35)',
                    'borderColor' => '#FF5000',
                ],
                [
                    'label' => 'Revenue (Rs)',
                    'type' => 'line',
                    'yAxisID' => 'y1',
                    'data' => $months->map(fn ($m) => (float) $orders->get($m->format('Y-m'), collect())->sum('total'))->all(),
                    'borderColor' => '#0B8A44',
                    'backgroundColor' => '#0B8A44',
                    'tension' => 0.3,
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0], 'title' => ['display' => true, 'text' => 'Orders']],
                'y1' => ['beginAtZero' => true, 'position' => 'right', 'grid' => ['drawOnChartArea' => false], 'title' => ['display' => true, 'text' => 'Revenue']],
            ],
        ];
    }
}
