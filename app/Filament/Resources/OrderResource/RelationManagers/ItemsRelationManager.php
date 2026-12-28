<?php
namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

/** The order's lines. Adding, changing or removing one moves stock and recalculates the order totals. */
class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';
    protected static ?string $title = 'Items';
    protected static ?string $icon = 'heroicon-o-shopping-bag';
    protected static bool $isLazy = false;

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('product_id')->label('Product')->required()->searchable()->preload()
                ->options(fn () => \App\Models\Product::orderBy('name')->pluck('name', 'id'))
                ->live()->afterStateUpdated(function ($state, Forms\Set $set) {
                    $p = \App\Models\Product::find($state);
                    if ($p) { $set('price', (float) $p->display_price); $set('product_name', $p->name); }
                }),
            Forms\Components\TextInput::make('quantity')->numeric()->integer()->minValue(1)->default(1)->required(),
            Forms\Components\TextInput::make('price')->label('Unit price')->numeric()->prefix('Rs')->minValue(0)->required(),
            Forms\Components\Hidden::make('product_name'),
        ])->columns(3);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product_name')
            ->paginated(false)
            ->columns([
                Tables\Columns\ImageColumn::make('product.image')->label('')->square()->size(48)->defaultImageUrl(fn () => \App\Support\Media::adminPlaceholder()),
                Tables\Columns\TextColumn::make('product_name')->label('Product')
                    ->url(fn ($record) => $record->product_id ? \App\Filament\Resources\ProductResource::getUrl('edit', ['record' => $record->product_id]) : null)
                    ->description(fn ($record) => $record->product?->sku ? 'SKU '.$record->product->sku : null),
                Tables\Columns\TextColumn::make('price')->label('Unit price')->money('PKR'),
                Tables\Columns\TextColumn::make('quantity')->label('Qty'),
                Tables\Columns\TextColumn::make('total')->money('PKR')
                    ->summarize(Tables\Columns\Summarizers\Sum::make()->money('PKR')->label('Items subtotal')),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Add item')->after(fn ($livewire) => $livewire->dispatch('order-items-changed')),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->after(fn ($livewire) => $livewire->dispatch('order-items-changed')),
                Tables\Actions\DeleteAction::make()->after(fn ($livewire) => $livewire->dispatch('order-items-changed')),
            ]);
    }
}
