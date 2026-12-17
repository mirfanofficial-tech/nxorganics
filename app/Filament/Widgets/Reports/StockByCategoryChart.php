<?php

namespace App\Filament\Widgets\Reports;

use App\Models\Category;
use Filament\Widgets\ChartWidget;

class StockByCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Units in stock by category';
    protected static ?string $maxHeight = '260px';
    protected static ?string $pollingInterval = null;
    protected int|string|array $columnSpan = 'full';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $rows = Category::withSum(['products as units' => fn ($q) => $q->where('track_stock', true)], 'stock')->orderByDesc('units')->get();

        return [
            'labels' => $rows->pluck('name')->all(),
            'datasets' => [['label' => 'Units', 'data' => $rows->map(fn ($c) => (int) $c->units)->all(), 'backgroundColor' => '#0B8A44', 'borderRadius' => 6]],
        ];
    }

    protected function getOptions(): array
    {
        return ['plugins' => ['legend' => ['display' => false]], 'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]]];
    }
}
