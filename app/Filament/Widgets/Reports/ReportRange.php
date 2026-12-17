<?php

namespace App\Filament\Widgets\Reports;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Order;

/** Shared date-range helpers for the Sales Reports widgets (reads the page filters). */
trait ReportRange
{
    protected function rangeStart(): Carbon
    {
        return Carbon::parse($this->filters['startDate'] ?? now()->subDays(29))->startOfDay();
    }

    protected function rangeEnd(): Carbon
    {
        return Carbon::parse($this->filters['endDate'] ?? now())->endOfDay();
    }

    protected function ordersInRange(): Builder
    {
        return Order::query()->whereBetween('created_at', [$this->rangeStart(), $this->rangeEnd()]);
    }

    /** The equally long period right before the selected one. */
    protected function previousOrders(): Builder
    {
        $days = max(1, $this->rangeStart()->diffInDays($this->rangeEnd()) + 1);
        return Order::query()->whereBetween('created_at', [$this->rangeStart()->copy()->subDays($days), $this->rangeStart()->copy()->subSecond()]);
    }
}
