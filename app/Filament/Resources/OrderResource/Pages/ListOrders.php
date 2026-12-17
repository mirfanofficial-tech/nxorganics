<?php
namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use App\Models\Order;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $tab = fn (string $label, ?string $status, string $color = 'gray') => Tab::make($label)
            ->badge(Order::when($status, fn ($q) => $q->where('status', $status))->count())
            ->badgeColor($color)
            ->modifyQueryUsing(fn ($query) => $status ? $query->where('status', $status) : $query);

        return [
            'all' => $tab('All', null),
            'pending' => $tab('Pending', 'pending', 'warning'),
            'confirmed' => $tab('Confirmed', 'confirmed', 'primary'),
            'packed' => $tab('Packed', 'packed', 'info'),
            'shipped' => $tab('Shipped', 'shipped', 'info'),
            'delivered' => $tab('Delivered', 'delivered', 'success'),
            'cancelled' => $tab('Cancelled', 'cancelled', 'danger'),
        ];
    }
}
