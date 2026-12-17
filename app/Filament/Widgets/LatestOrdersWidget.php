<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestOrdersWidget extends TableWidget
{
    protected static ?string $heading = 'Latest orders';
    protected static ?int $sort = 4;
    protected int|string|array $columnSpan = 'full';
    protected static ?string $pollingInterval = '60s';

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->latest()->limit(8))
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('order_number')->label('Order')->weight('bold'),
                Tables\Columns\TextColumn::make('customer_name')->label('Customer')->description(fn (Order $r) => $r->customer_phone),
                Tables\Columns\TextColumn::make('coupon_code')->label('Coupon')->badge()->placeholder('—'),
                Tables\Columns\TextColumn::make('total')->money('PKR')->alignEnd(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'delivered' => 'success', 'cancelled' => 'danger', 'shipped', 'packed' => 'info', 'confirmed' => 'primary', default => 'warning',
                }),
                Tables\Columns\TextColumn::make('created_at')->label('Placed')->since(),
            ])
            ->recordUrl(fn (Order $r) => OrderResource::getUrl('edit', ['record' => $r]))
            ->emptyStateHeading('No orders yet')
            ->emptyStateDescription('New orders will show up here.');
    }
}
