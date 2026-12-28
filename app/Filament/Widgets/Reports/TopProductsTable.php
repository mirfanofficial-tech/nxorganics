<?php

namespace App\Filament\Widgets\Reports;

use App\Filament\Resources\ProductResource;
use App\Models\Product;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Facades\DB;

class TopProductsTable extends TableWidget
{
    use InteractsWithPageFilters, ReportRange;

    protected static ?string $heading = 'Best-selling products';
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $start = $this->rangeStart(); $end = $this->rangeEnd();
        $sub = fn (string $expr) => DB::table('order_items')->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereColumn('order_items.product_id', 'products.id')->where('orders.status', '!=', 'cancelled')
            ->whereBetween('orders.created_at', [$start, $end])->selectRaw($expr);

        return $table
            ->query(Product::query()->select('products.*')
                ->selectSub($sub('COALESCE(SUM(order_items.quantity),0)'), 'units_sold')
                ->selectSub($sub('COALESCE(SUM(order_items.total),0)'), 'revenue_sum')
                ->whereExists(fn ($q) => $q->select(DB::raw(1))->from('order_items')->join('orders', 'orders.id', '=', 'order_items.order_id')
                    ->whereColumn('order_items.product_id', 'products.id')->where('orders.status', '!=', 'cancelled')->whereBetween('orders.created_at', [$start, $end]))
                ->orderByDesc('revenue_sum')->limit(10))
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('rank')->label('#')->rowIndex(),
                Tables\Columns\ImageColumn::make('image')->label('')->square()->size(40)->defaultImageUrl(fn () => \App\Support\Media::adminPlaceholder()),
                Tables\Columns\TextColumn::make('name')->label('Product')->weight('bold')->description(fn ($record) => $record->category?->name),
                Tables\Columns\TextColumn::make('units_sold')->label('Units sold')->badge()->color('gray')->alignCenter(),
                Tables\Columns\TextColumn::make('revenue_sum')->label('Revenue')->alignEnd()->weight('bold')->formatStateUsing(fn ($state) => 'Rs ' . number_format((float) $state)),
                Tables\Columns\TextColumn::make('stock')->label('Stock')->badge()->alignCenter()
                    ->color(fn ($state) => (int) $state <= 0 ? 'danger' : ((int) $state <= 5 ? 'warning' : 'success'))
                    ->formatStateUsing(fn ($state, $record) => $record->track_stock ? ((int) $state <= 0 ? 'Sold out' : $state) : '∞'),
            ])
            ->recordUrl(fn (Product $r) => ProductResource::getUrl('edit', ['record' => $r]))
            ->emptyStateHeading('No sales in this period')->emptyStateDescription('Try a wider date range.');
    }
}
