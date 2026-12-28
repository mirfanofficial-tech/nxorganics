<?php
namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                    Forms\Components\Section::make('Product details')->icon('heroicon-o-shopping-bag')->columns(2)->schema([
                        Forms\Components\TextInput::make('name')->required()->live(onBlur: true)->columnSpanFull()
                            ->afterStateUpdated(fn ($state, callable $set, ?Product $record) => $record ? null : $set('slug', Str::slug($state))),
                        Forms\Components\Select::make('category_id')->label('Category')->relationship('category', 'name')->searchable()->preload()->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')->required()->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                                Forms\Components\TextInput::make('slug')->required()->unique('categories', 'slug'),
                            ]),
                        Forms\Components\TextInput::make('sku')->label('SKU')->prefixIcon('heroicon-o-hashtag'),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->prefix('/product/')->columnSpanFull(),
                        Forms\Components\Textarea::make('short_description')->rows(2)->columnSpanFull()->helperText('Shown under the product name and on cards.'),
                    ]),
                    Forms\Components\Section::make('Content')->icon('heroicon-o-document-text')->collapsible()->schema([
                        Forms\Components\Tabs::make('content')->tabs([
                            Forms\Components\Tabs\Tab::make('Description')->schema([Forms\Components\RichEditor::make('description')->hiddenLabel()]),
                            Forms\Components\Tabs\Tab::make('Ingredients')->schema([Forms\Components\RichEditor::make('ingredients')->hiddenLabel()]),
                            Forms\Components\Tabs\Tab::make('How to use')->schema([Forms\Components\RichEditor::make('how_to_use')->hiddenLabel()]),
                        ]),
                    ]),
                    Forms\Components\Section::make('Search engine (SEO)')->icon('heroicon-o-magnifying-glass')->collapsible()->collapsed()->columns(1)->schema([
                        Forms\Components\TextInput::make('meta_title')->maxLength(70)->helperText('Leave empty to use the product name.'),
                        Forms\Components\Textarea::make('meta_description')->rows(2)->maxLength(170),
                    ]),
                ]),
                Forms\Components\Group::make()->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Section::make('Visibility')->icon('heroicon-o-eye')->schema([
                        Forms\Components\Toggle::make('is_active')->label('Visible on the store')->default(true),
                        Forms\Components\Toggle::make('is_featured')->label('Featured on the home page')->default(false),
                    ]),
                    Forms\Components\Section::make('Pricing')->icon('heroicon-o-banknotes')->schema([
                        Forms\Components\TextInput::make('price')->label('Regular price')->numeric()->required()->prefix('Rs')->minValue(0)->live(onBlur: true),
                        Forms\Components\TextInput::make('sale_price')->numeric()->prefix('Rs')->minValue(0)->live(onBlur: true)
                            ->lt('price')->validationMessages(['lt' => 'The sale price must be lower than the regular price.'])
                            ->helperText(function (Forms\Get $get) {
                                $p = (float) $get('price'); $sp = (float) $get('sale_price');
                                return ($p > 0 && $sp > 0 && $sp < $p) ? 'Customers see ' . round(($p - $sp) / $p * 100) . '% off.' : 'Leave empty for no sale.';
                            }),
                    ]),
                    Forms\Components\Section::make('Inventory')->icon('heroicon-o-archive-box')->schema([
                        Forms\Components\Toggle::make('track_stock')->label('Track stock')->default(true)->live()
                            ->helperText('Off: always available to order.'),
                        Forms\Components\TextInput::make('stock')->numeric()->integer()->minValue(0)->default(0)
                            ->visible(fn (Forms\Get $get) => (bool) $get('track_stock')),
                    ]),
                    Forms\Components\Section::make('Images')->icon('heroicon-o-photo')->schema([
                        Forms\Components\FileUpload::make('image')->label('Main image')->image()->directory('products')->imageEditor(),
                        Forms\Components\FileUpload::make('gallery')->label('Extra gallery images')->image()->multiple()->reorderable()->maxFiles(8)->directory('products/gallery')
                            ->helperText('Shown as thumbnails on the product page.'),
                    ]),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image')->label('')->square()->size(56)->defaultImageUrl(fn () => \App\Support\Media::adminPlaceholder()),
            Tables\Columns\TextColumn::make('name')->searchable()->sortable()->weight('bold')->limit(40)
                ->description(fn (Product $r) => $r->sku ? 'SKU ' . $r->sku : null),
            Tables\Columns\TextColumn::make('category.name')->label('Category')->badge()->color('gray')->sortable(),
            Tables\Columns\TextColumn::make('price')->label('Price')->sortable()->alignEnd()
                ->formatStateUsing(fn ($state, Product $r) => 'Rs ' . number_format((float) ($r->sale_price ?: $r->price)))
                ->weight('bold')
                ->description(fn (Product $r) => $r->sale_price ? 'was Rs ' . number_format((float) $r->price) . ' · -' . $r->discount_percent . '%' : null),
            Tables\Columns\TextColumn::make('stock')->sortable()->badge()->alignCenter()
                ->state(fn (Product $r) => $r->track_stock ? (int) $r->stock : null)
                ->formatStateUsing(fn ($state) => $state === null ? 'Untracked' : ($state <= 0 ? 'Sold out' : $state . ' in stock'))
                ->color(fn ($state) => $state === null ? 'gray' : ($state <= 0 ? 'danger' : ($state <= 5 ? 'warning' : 'success'))),
            Tables\Columns\ToggleColumn::make('is_active')->label('Visible'),
            Tables\Columns\ToggleColumn::make('is_featured')->label('Featured')->toggleable(),
            Tables\Columns\TextColumn::make('updated_at')->label('Updated')->since()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])->defaultSort('created_at', 'desc')
          ->striped()
          ->searchPlaceholder('Search name, SKU…')
          ->recordUrl(fn (Product $r) => static::getUrl('edit', ['record' => $r]))
          ->filters([
              Tables\Filters\SelectFilter::make('category')->relationship('category', 'name')->multiple()->preload(),
              Tables\Filters\TernaryFilter::make('is_active')->label('Visibility')->trueLabel('Visible')->falseLabel('Hidden'),
              Tables\Filters\TernaryFilter::make('is_featured')->label('Featured'),
              Tables\Filters\Filter::make('on_sale')->label('On sale')->toggle()
                  ->query(fn ($query) => $query->whereNotNull('sale_price')->where('sale_price', '>', 0)),
              Tables\Filters\Filter::make('low_stock')->label('Low or out of stock')->toggle()
                  ->query(fn ($query) => $query->where('track_stock', true)->where('stock', '<=', 5)),
          ])
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\Action::make('view')->label('View on store')->icon('heroicon-o-arrow-top-right-on-square')
                      ->url(fn (Product $r) => url('/product/' . $r->slug), true),
                  Tables\Actions\EditAction::make(),
                  Tables\Actions\ReplicateAction::make()->label('Duplicate')->excludeAttributes(['slug', 'sku'])
                      ->beforeReplicaSaved(function (Product $replica) {
                          $replica->name = $replica->name . ' (copy)';
                          $replica->slug = Str::slug($replica->name) . '-' . Str::lower(Str::random(4));
                          $replica->is_active = false;
                      })->successRedirectUrl(fn (Product $replica) => static::getUrl('edit', ['record' => $replica])),
                  Tables\Actions\DeleteAction::make(),
              ]),
          ])
          ->bulkActions([
              Tables\Actions\BulkActionGroup::make([
                  Tables\Actions\BulkAction::make('show')->label('Make visible')->icon('heroicon-o-eye')->deselectRecordsAfterCompletion()
                      ->action(fn ($records) => $records->each->update(['is_active' => true])),
                  Tables\Actions\BulkAction::make('hide')->label('Hide from store')->icon('heroicon-o-eye-slash')->deselectRecordsAfterCompletion()
                      ->action(fn ($records) => $records->each->update(['is_active' => false])),
                  Tables\Actions\DeleteBulkAction::make(),
              ]),
          ])
          ->emptyStateHeading('No products yet')
          ->emptyStateDescription('Add your first product to start selling.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
