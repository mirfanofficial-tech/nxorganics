<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected static ?string $pollingInterval = '60s';

    /** Daily counts for the last 7 days, oldest first (for sparklines). */
    private function spark($query): array
    {
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->toDateString());
        $counts = $query->clone()->where('created_at', '>=', now()->subDays(6)->startOfDay())->get(['created_at'])
            ->groupBy(fn ($r) => $r->created_at->toDateString())->map->count();
        return $days->map(fn ($d) => (int) ($counts[$d] ?? 0))->all();
    }

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        $revenue = (float) Order::where('status', '!=', 'cancelled')->sum('total');
        $pending = Order::where('status', 'pending')->count();

        return [
            Stat::make('Total Orders', Order::count())
                ->description($pending . ' pending')
                ->chart($this->spark(Order::query()))
                ->color('success'),
            Stat::make('Orders today', Order::whereDate('created_at', today())->count())
                ->description('Rs '.number_format((float) Order::whereDate('created_at', today())->where('status', '!=', 'cancelled')->sum('total')).' today')
                ->chart($this->spark(Order::query()))
                ->color('warning'),
            Stat::make('Revenue (excl. cancelled)', 'Rs ' . number_format($revenue))
                ->description('Avg Rs ' . number_format(Order::count() ? $revenue / max(1, Order::where('status', '!=', 'cancelled')->count()) : 0))
                ->color('primary'),
            Stat::make('Products', Product::count())
                ->description(Product::where('track_stock', true)->where('stock', '<=', 5)->count() . ' low on stock')
                ->color('info'),
            Stat::make('Customers', Customer::count())
                ->description('Saved customer records')
                ->color('info'),
            Stat::make('Unread messages', ContactMessage::where('is_read', false)->count())
                ->description('Contact form inbox')
                ->color('warning'),
        ];
    }
}
