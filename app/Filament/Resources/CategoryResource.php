<?php
namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                    Forms\Components\Section::make('Category')->icon('heroicon-o-tag')->columns(2)->schema([
                        Forms\Components\TextInput::make('name')->required()->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set, ?Category $record) => $record ? null : $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->prefix('?category='),
                        Forms\Components\Select::make('parent_id')->label('Parent category')->relationship('parent', 'name', fn ($query, ?Category $record) => $record ? $query->where('id', '!=', $record->id) : $query)
                            ->searchable()->preload()->placeholder('None (top level)')->columnSpanFull(),
                        Forms\Components\Textarea::make('description')->rows(3)->columnSpanFull()->helperText('Short text about this category.'),
                    ]),
                    Forms\Components\Section::make('Search engine (SEO)')->icon('heroicon-o-magnifying-glass')->collapsible()->collapsed()->schema([
                        Forms\Components\TextInput::make('meta_title')->maxLength(70)->helperText('Leave empty to use the category name.'),
                        Forms\Components\Textarea::make('meta_description')->rows(2)->maxLength(170),
                    ]),
                ]),
                Forms\Components\Group::make()->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Section::make('Visibility')->icon('heroicon-o-eye')->schema([
                        Forms\Components\Toggle::make('is_active')->label('Visible on the store')->default(true),
                        Forms\Components\TextInput::make('sort_order')->numeric()->integer()->default(0)->helperText('Lower numbers appear first in menus and filters.'),
                    ]),
                    Forms\Components\Section::make('Image')->icon('heroicon-o-photo')->schema([
                        Forms\Components\FileUpload::make('image')->hiddenLabel()->image()->directory('categories')->imageEditor(),
                    ]),
                ]),
            ]),
        ]);
    }

    /** Refuse to delete a category that still has products; return true when blocked. */
    protected static function blocked(Category $category): bool
    {
        $n = $category->products()->count();
        if ($n === 0) return false;
        \Filament\Notifications\Notification::make()->danger()->title('Cannot delete "' . $category->name . '"')
            ->body("It still has {$n} product" . ($n === 1 ? '' : 's') . '. Move or delete them first.')->send();
        return true;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image')->label('')->square()->size(48)->defaultImageUrl(fn () => \App\Support\Media::adminPlaceholder()),
            Tables\Columns\TextColumn::make('name')->searchable()->sortable()->weight('bold')
                ->description(fn (Category $r) => $r->parent ? 'Under ' . $r->parent->name : ($r->description ? \Illuminate\Support\Str::limit($r->description, 60) : null)),
            Tables\Columns\TextColumn::make('slug')->toggleable(isToggledHiddenByDefault: true)->color('gray'),
            Tables\Columns\TextColumn::make('products_count')->counts('products')->label('Products')->badge()->color('gray')->alignCenter()->sortable(),
            Tables\Columns\ToggleColumn::make('is_active')->label('Visible'),
            Tables\Columns\TextColumn::make('sort_order')->label('Order')->sortable()->alignCenter(),
        ])->defaultSort('sort_order')
          ->reorderable('sort_order')
          ->striped()
          ->recordUrl(fn (Category $r) => static::getUrl('edit', ['record' => $r]))
          ->filters([
              Tables\Filters\TernaryFilter::make('is_active')->label('Visibility')->trueLabel('Visible')->falseLabel('Hidden'),
              Tables\Filters\TernaryFilter::make('top_level')->label('Level')->trueLabel('Top level')->falseLabel('Sub-categories')
                  ->queries(
                      true: fn ($query) => $query->whereNull('parent_id'),
                      false: fn ($query) => $query->whereNotNull('parent_id'),
                      blank: fn ($query) => $query,
                  ),
          ])
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\Action::make('view')->label('View on store')->icon('heroicon-o-arrow-top-right-on-square')
                      ->url(fn (Category $r) => url('/shop?category=' . $r->slug), true),
                  Tables\Actions\EditAction::make(),
                  Tables\Actions\DeleteAction::make()->before(function (Category $record, Tables\Actions\DeleteAction $action) {
                      if (static::blocked($record)) $action->cancel();
                  }),
              ]),
          ])
          ->bulkActions([
              Tables\Actions\BulkActionGroup::make([
                  Tables\Actions\DeleteBulkAction::make()->before(function ($records, Tables\Actions\DeleteBulkAction $action) {
                      foreach ($records as $r) { if (static::blocked($r)) { $action->cancel(); return; } }
                  }),
              ]),
          ])
          ->emptyStateHeading('No categories yet')
          ->emptyStateDescription('Create categories to organise your products.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
