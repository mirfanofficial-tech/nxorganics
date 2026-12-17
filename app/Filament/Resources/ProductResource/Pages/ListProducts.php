<?php
namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use App\Models\Product;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All')->badge(Product::count()),
            'active' => Tab::make('Visible')->badge(Product::where('is_active', true)->count())->badgeColor('success')
                ->modifyQueryUsing(fn ($query) => $query->where('is_active', true)),
            'hidden' => Tab::make('Hidden')->badge(Product::where('is_active', false)->count())->badgeColor('gray')
                ->modifyQueryUsing(fn ($query) => $query->where('is_active', false)),
            'low' => Tab::make('Low stock')->badge(Product::where('track_stock', true)->where('stock', '<=', 5)->count())->badgeColor('warning')
                ->modifyQueryUsing(fn ($query) => $query->where('track_stock', true)->where('stock', '<=', 5)),
        ];
    }
}
