<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;

class SalesReports extends BaseDashboard
{
    use HasFiltersForm;

    protected static string $routePath = 'sales-reports';
    protected static ?string $slug = 'sales-reports';
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Reports';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Sales Reports';
    protected static ?string $title = 'Sales Reports';

    public static function getNavigationIcon(): string|\Illuminate\Contracts\Support\Htmlable|null
    {
        return null;
    }

    public function getSubheading(): ?string
    {
        return 'Revenue, orders and best sellers for the period you choose.';
    }

    public function mount(): void
    {
        $this->filters['range'] ??= '30';
        $this->filters['startDate'] ??= now()->subDays(29)->toDateString();
        $this->filters['endDate'] ??= now()->toDateString();
    }

    public function filtersForm(Form $form): Form
    {
        return $form->schema([
            Section::make()->columns(3)->schema([
                Select::make('range')->label('Period')->native(false)->selectablePlaceholder(false)->live()
                    ->options(['7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days', '180' => 'Last 6 months', '365' => 'Last 12 months', 'custom' => 'Custom range'])
                    ->afterStateUpdated(function ($state, Set $set) {
                        if ($state !== 'custom') {
                            $set('startDate', now()->subDays((int) $state - 1)->toDateString());
                            $set('endDate', now()->toDateString());
                        }
                    }),
                DatePicker::make('startDate')->label('From')->maxDate(now())->live()->afterStateUpdated(fn (Set $set) => $set('range', 'custom')),
                DatePicker::make('endDate')->label('To')->maxDate(now())->live()->afterStateUpdated(fn (Set $set) => $set('range', 'custom')),
            ]),
        ]);
    }

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\Reports\ReportStats::class,
            \App\Filament\Widgets\Reports\RevenueTrendChart::class,
            \App\Filament\Widgets\Reports\StatusBreakdownChart::class,
            \App\Filament\Widgets\Reports\SalesByCityChart::class,
            \App\Filament\Widgets\Reports\TopProductsTable::class,
        ];
    }
}
