<?php
namespace App\Filament\Resources;

use App\Filament\Resources\MenuItemResource\Pages;
use App\Models\MenuItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MenuItemResource extends Resource
{
    protected static ?string $model = MenuItem::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Storefront';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationLabel = 'Menus';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Section::make('Link')->icon('heroicon-o-link')->columnSpan(['lg' => 2])->schema([
                    Forms\Components\TextInput::make('title')->label('Label')->required()->maxLength(100),
                    Forms\Components\TextInput::make('url')->label('Link')->required()->helperText('e.g. /shop, /blog, /page/about-us or https://…'),
                ]),
                Forms\Components\Section::make('Placement')->icon('heroicon-o-bars-3')->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Select::make('location')->options(['header' => 'Header menu', 'footer' => 'Footer – Quick Links', 'support' => 'Footer – Customer Support'])->default('header')->required()->native(false)->selectablePlaceholder(false),
                    Forms\Components\TextInput::make('sort_order')->numeric()->integer()->default(0)->helperText('Lower numbers first.'),
                    Forms\Components\Toggle::make('is_active')->label('Visible')->default(true),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->label('Label')->searchable()->weight('bold')->description(fn ($record) => $record->url),
            Tables\Columns\TextColumn::make('location')->badge()->color(fn ($state) => match ($state) { 'header' => 'primary', 'footer' => 'info', default => 'gray' })
                ->formatStateUsing(fn ($state) => match ($state) { 'header' => 'Header', 'footer' => 'Footer · Quick Links', 'support' => 'Footer · Support', default => $state }),
            Tables\Columns\ToggleColumn::make('is_active')->label('Visible'),
        ])->defaultSort('sort_order')->reorderable('sort_order')->striped()
          ->recordUrl(fn ($record) => static::getUrl('edit', ['record' => $record]))
          ->filters([Tables\Filters\SelectFilter::make('location')->options(['header' => 'Header', 'footer' => 'Footer', 'support' => 'Support'])])
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\EditAction::make(),
                  Tables\Actions\DeleteAction::make(),
              ]),
          ])
          ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
          ->emptyStateHeading('No custom menu items')->emptyStateDescription('Leave a location empty to use the built-in default links.');
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Leave a location empty to use the built-in default links.';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMenuItems::route('/'),
            'create' => Pages\CreateMenuItem::route('/create'),
            'edit' => Pages\EditMenuItem::route('/{record}/edit'),
        ];
    }
}
