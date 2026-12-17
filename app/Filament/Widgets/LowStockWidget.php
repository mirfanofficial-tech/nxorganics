<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ProductResource;
use App\Models\Product;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockWidget extends TableWidget
{
    protected static ?string $heading = 'Low stock';
    protected static ?int $sort = 3;
    protected static ?string $pollingInterval = '60s';

    public function table(Table $table): Table
    {
        return $table
            ->query(Product::query()->where('track_stock', true)->where('stock', '<=', 5)->orderBy('stock')->limit(6))
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('name')->weight('bold')->limit(28),
                Tables\Columns\TextColumn::make('stock')->badge()->alignEnd()
                    ->color(fn ($state) => (int) $state <= 0 ? 'danger' : 'warning')
                    ->formatStateUsing(fn ($state) => (int) $state <= 0 ? 'Sold out' : $state . ' left'),
            ])
            ->recordUrl(fn (Product $r) => ProductResource::getUrl('edit', ['record' => $r]))
            ->emptyStateHeading('Stock looks healthy')
            ->emptyStateDescription('Nothing is running low.')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}
