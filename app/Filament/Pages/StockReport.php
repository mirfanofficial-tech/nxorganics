<?php

namespace App\Filament\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\Product;
use Filament\Actions\Action as HeaderAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class StockReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Reports';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Stock Report';
    protected static ?string $title = 'Stock Report';
    protected static ?string $slug = 'stock-report';
    protected static string $view = 'filament.pages.stock-report';

    public function getSubheading(): ?string
    {
        return 'What you have, what is running low, and how fast each product is selling.';
    }

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\Reports\StockStats::class,
            \App\Filament\Widgets\Reports\StockByCategoryChart::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 2;
    }

    protected function getHeaderActions(): array
    {
        return [
            HeaderAction::make('export')->label('Export CSV')->icon('heroicon-o-arrow-down-tray')->color('gray')
                ->action(fn () => response()->streamDownload(function () {
                    $out = fopen('php://output', 'w');
                    fputcsv($out, ['Product', 'SKU', 'Category', 'Price', 'Tracked', 'Stock', 'Sold (30 days)']);
                    foreach ($this->baseQuery()->with('category')->orderBy('name')->cursor() as $p) {
                        fputcsv($out, [$p->name, $p->sku, $p->category?->name, $p->sale_price ?: $p->price, $p->track_stock ? 'yes' : 'no', $p->track_stock ? $p->stock : '', (int) $p->sold_30]);
                    }
                    fclose($out);
                }, 'stock-report-' . now()->format('Y-m-d') . '.csv')),
        ];
    }

    protected function baseQuery()
    {
        return Product::query()->select('products.*')->selectSub(
            DB::table('order_items')->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->whereColumn('order_items.product_id', 'products.id')->where('orders.status', '!=', 'cancelled')
                ->where('orders.created_at', '>=', now()->subDays(30))->selectRaw('COALESCE(SUM(order_items.quantity),0)'),
            'sold_30'
        );
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->baseQuery()->with('category'))
            ->heading('Inventory')
            ->defaultSort('stock')
            ->striped()
            ->paginated([10, 25, 50])
            ->searchPlaceholder('Search name, SKU…')
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('')->square()->size(44)->defaultImageUrl(fn () => \App\Support\Media::adminPlaceholder()),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable()->weight('bold')->limit(34)->description(fn (Product $record) => $record->sku ? 'SKU ' . $record->sku : null),
                Tables\Columns\TextColumn::make('category.name')->label('Category')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('price')->label('Price')->alignEnd()
                    ->formatStateUsing(fn ($state, Product $record) => 'Rs ' . number_format((float) ($record->sale_price ?: $record->price))),
                Tables\Columns\TextColumn::make('stock')->label('Stock')->sortable()->badge()->alignCenter()
                    ->formatStateUsing(fn ($state, Product $record) => !$record->track_stock ? 'Not tracked' : ((int) $state <= 0 ? 'Sold out' : $state . ' units'))
                    ->color(fn ($state, Product $record) => !$record->track_stock ? 'gray' : ((int) $state <= 0 ? 'danger' : ((int) $state <= 5 ? 'warning' : 'success'))),
                Tables\Columns\TextColumn::make('sold_30')->label('Sold (30 days)')->sortable()->alignCenter(),
                Tables\Columns\TextColumn::make('cover')->label('Stock lasts')->alignCenter()
                    ->state(function (Product $record) {
                        if (!$record->track_stock) return '—';
                        $sold = (int) $record->sold_30;
                        if ($sold === 0) return $record->stock > 0 ? 'No recent sales' : '—';
                        return (int) $record->stock <= 0 ? 'Now' : '~' . max(1, (int) round($record->stock / ($sold / 30))) . ' days';
                    })
                    ->color(fn (string $state) => str_starts_with($state, '~') && (int) trim($state, '~ days') <= 14 ? 'warning' : 'gray'),
                Tables\Columns\TextColumn::make('value')->label('Stock value')->alignEnd()
                    ->state(fn (Product $record) => $record->track_stock ? 'Rs ' . number_format((int) $record->stock * (float) ($record->sale_price ?: $record->price)) : '—'),
                Tables\Columns\IconColumn::make('is_active')->label('Visible')->boolean()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('level')->label('Stock level')->options([
                    'out' => 'Sold out', 'low' => 'Low (1–5)', 'ok' => 'In stock (6+)', 'untracked' => 'Not tracked',
                ])->query(function ($query, array $data) {
                    return match ($data['value'] ?? null) {
                        'out' => $query->where('track_stock', true)->where('stock', '<=', 0),
                        'low' => $query->where('track_stock', true)->where('stock', '>', 0)->where('stock', '<=', 5),
                        'ok' => $query->where('track_stock', true)->where('stock', '>', 5),
                        'untracked' => $query->where('track_stock', false),
                        default => $query,
                    };
                }),
                Tables\Filters\SelectFilter::make('category_id')->label('Category')->relationship('category', 'name')->preload(),
                Tables\Filters\TernaryFilter::make('is_active')->label('Visibility')->trueLabel('Visible')->falseLabel('Hidden'),
            ])
            ->actions([
                Tables\Actions\Action::make('adjust')->label('Set stock')->icon('heroicon-o-pencil-square')->color('primary')
                    ->visible(fn (Product $record) => (bool) $record->track_stock)
                    ->modalHeading(fn (Product $record) => 'Set stock — ' . $record->name)->modalWidth('sm')
                    ->fillForm(fn (Product $record) => ['stock' => (int) $record->stock])
                    ->form([Forms\Components\TextInput::make('stock')->label('Units in stock')->numeric()->integer()->minValue(0)->required()])
                    ->action(function (Product $record, array $data) {
                        $record->update(['stock' => (int) $data['stock']]);
                        Notification::make()->title('Stock updated')->success()->send();
                    }),
                Tables\Actions\Action::make('edit')->label('Edit')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')
                    ->url(fn (Product $record) => ProductResource::getUrl('edit', ['record' => $record])),
            ])
            ->emptyStateHeading('No products found');
    }
}
