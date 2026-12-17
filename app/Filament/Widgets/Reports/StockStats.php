<?php

namespace App\Filament\Widgets\Reports;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as Base;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StockStats extends Base
{
    protected static ?string $pollingInterval = null;

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        $tracked = Product::where('track_stock', true);
        $units = (int) (clone $tracked)->sum('stock');
        $value = (float) Product::where('track_stock', true)->selectRaw('COALESCE(SUM(stock * COALESCE(NULLIF(sale_price,0), price)),0) v')->value('v');
        $low = (clone $tracked)->where('stock', '>', 0)->where('stock', '<=', 5)->count();
        $out = (clone $tracked)->where('stock', '<=', 0)->count();

        return [
            Stat::make('Products', number_format(Product::count()))->description(Product::where('is_active', true)->count() . ' visible on the store')->color('primary'),
            Stat::make('Units in stock', number_format($units))->description(Product::where('track_stock', false)->count() . ' product(s) not tracked')->color('success'),
            Stat::make('Stock value (at selling price)', 'Rs ' . number_format($value))->description('Tracked products only')->color('info'),
            Stat::make('Low stock', number_format($low))->description('1 to 5 units left')->color($low ? 'warning' : 'gray'),
            Stat::make('Out of stock', number_format($out))->description($out ? 'Customers cannot order these' : 'Nothing sold out')->color($out ? 'danger' : 'gray'),
            Stat::make('Sold in last 30 days', number_format((int) \App\Models\OrderItem::whereHas('order', fn ($q) => $q->where('status', '!=', 'cancelled')->where('created_at', '>=', now()->subDays(30)))->sum('quantity')))
                ->description('Units, cancelled orders excluded')->color('warning'),
        ];
    }
}
