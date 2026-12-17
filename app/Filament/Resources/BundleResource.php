<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BundleResource\Pages;
use App\Models\Bundle;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BundleResource extends Resource
{
    protected static ?string $model = Bundle::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                    Forms\Components\Section::make('Bundle')->icon('heroicon-o-gift')->columns(2)->schema([
                        Forms\Components\TextInput::make('name')->required()->maxLength(191)->live(onBlur: true)->columnSpanFull()
                            ->afterStateUpdated(fn ($state, callable $set, ?Bundle $record) => $record ? null : $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->columnSpanFull(),
                        Forms\Components\TextInput::make('tagline')->maxLength(191)->columnSpanFull()->helperText('One short line shown on the card, e.g. "Everything for healthy hair".'),
                        Forms\Components\Textarea::make('description')->rows(3)->columnSpanFull(),
                    ]),
                    Forms\Components\Section::make('Products in this bundle')->icon('heroicon-o-squares-plus')
                        ->description('Customers get all of these for the bundle price. Stock is taken from each product when the bundle is ordered.')->schema([
                        Forms\Components\Repeater::make('items')->relationship()->hiddenLabel()->columns(3)->minItems(2)->required()->live()->addActionLabel('Add product')
                            ->schema([
                                Forms\Components\Select::make('product_id')->label('Product')->required()->searchable()->preload()->live()->columnSpan(2)
                                    ->options(fn () => Product::orderBy('name')->get()->mapWithKeys(fn ($p) => [$p->id => $p->name.' — Rs '.number_format((float) $p->display_price)]))
                                    ->distinct()->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                                Forms\Components\TextInput::make('quantity')->numeric()->integer()->minValue(1)->default(1)->required()->live(),
                            ]),
                    ]),
                ]),
                Forms\Components\Group::make()->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Section::make('Price')->icon('heroicon-o-banknotes')->schema([
                        Forms\Components\TextInput::make('price')->label('Bundle price')->numeric()->prefix('Rs')->required()->minValue(1)->live(onBlur: true),
                        Forms\Components\Placeholder::make('worth')->label('Separate price')->content(function (Forms\Get $get) {
                            $ids = collect($get('items') ?? [])->filter(fn ($r) => !empty($r['product_id']));
                            $prods = Product::whereIn('id', $ids->pluck('product_id'))->get()->keyBy('id');
                            $total = $ids->sum(fn ($r) => (float) ($prods[$r['product_id']]->display_price ?? 0) * max(1, (int) ($r['quantity'] ?? 1)));
                            $price = (float) $get('price');
                            $txt = 'Rs '.number_format($total);
                            if ($price > 0 && $total > 0) $txt .= $price < $total ? ' → customers save Rs '.number_format($total - $price).' ('.round((1 - $price / $total) * 100).'%)' : ' — bundle costs more than buying separately';
                            return $txt;
                        }),
                    ]),
                    Forms\Components\Section::make('Image & visibility')->icon('heroicon-o-photo')->schema([
                        Forms\Components\FileUpload::make('image')->image()->directory('bundles')->imageEditor()->helperText('Optional. Without one, a collage of the product photos is shown.'),
                        Forms\Components\Toggle::make('is_active')->label('Active (visible in shop)')->default(true),
                        Forms\Components\Toggle::make('is_featured')->label('Show on home page')->default(true),
                        Forms\Components\TextInput::make('sort_order')->numeric()->integer()->default(0)->helperText('Lower numbers show first.'),
                    ]),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->modifyQueryUsing(fn ($query) => $query->with('items.product'))
            ->defaultSort('sort_order')->reorderable('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('image')->square()->size(48)
                    ->defaultImageUrl(fn ($record) => $record->items->first()?->product?->image ? \App\Support\Media::url($record->items->first()->product->image) : null),
                Tables\Columns\TextColumn::make('name')->searchable()->weight('bold')
                    ->description(fn (Bundle $record) => $record->items->map(fn ($i) => $i->quantity.'× '.($i->product?->name ?? '?'))->implode(', ')),
                Tables\Columns\TextColumn::make('price')->money('PKR')->sortable()
                    ->description(fn (Bundle $record) => $record->savings > 0 ? 'Worth Rs '.number_format($record->regular_total).' · save '.$record->discount_percent.'%' : null),
                Tables\Columns\TextColumn::make('stock')->label('Can sell')->state(fn (Bundle $record) => $record->available() ?? '∞')->badge()
                    ->color(fn (Bundle $record) => $record->available() === 0 ? 'danger' : 'success'),
                Tables\Columns\ToggleColumn::make('is_featured')->label('On home'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBundles::route('/'),
            'create' => Pages\CreateBundle::route('/create'),
            'edit' => Pages\EditBundle::route('/{record}/edit'),
        ];
    }
}
