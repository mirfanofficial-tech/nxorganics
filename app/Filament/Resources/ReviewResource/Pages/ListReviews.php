<?php
namespace App\Filament\Resources\ReviewResource\Pages;

use App\Filament\Resources\ReviewResource;
use Filament\Actions;
use App\Models\Review;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;

class ListReviews extends ListRecords
{
    protected static string $resource = ReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All')->badge(Review::count()),
            'pending' => Tab::make('Awaiting approval')->badge(Review::where('is_approved', false)->count())->badgeColor('warning')
                ->modifyQueryUsing(fn ($query) => $query->where('is_approved', false)),
            'approved' => Tab::make('Approved')->badge(Review::where('is_approved', true)->count())->badgeColor('success')
                ->modifyQueryUsing(fn ($query) => $query->where('is_approved', true)),
        ];
    }
}
