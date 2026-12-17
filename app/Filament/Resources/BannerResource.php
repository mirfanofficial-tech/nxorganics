<?php
namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Storefront';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Section::make('Banner')->icon('heroicon-o-photo')->columnSpan(['lg' => 2])->columns(2)->schema([
                    Forms\Components\FileUpload::make('image')->image()->imageEditor()->directory('banners')->required()->columnSpanFull(),
                    Forms\Components\TextInput::make('title')->maxLength(191),
                    Forms\Components\TextInput::make('link')->label('Link URL')->maxLength(191)->prefixIcon('heroicon-o-link')->helperText('e.g. /shop or https://…'),
                ]),
                Forms\Components\Section::make('Placement')->icon('heroicon-o-eye')->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Select::make('position')->options(['home' => 'Home', 'shop' => 'Shop', 'promo' => 'Promotional'])->default('home')->required()->native(false)->selectablePlaceholder(false),
                    Forms\Components\TextInput::make('sort_order')->numeric()->integer()->default(0)->helperText('Lower numbers first.'),
                    Forms\Components\Toggle::make('is_active')->label('Visible on the store')->default(true),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image')->label('')->width(120)->height(56)->extraImgAttributes(['style' => 'object-fit:cover;border-radius:10px']),
            Tables\Columns\TextColumn::make('title')->searchable()->limit(40)->weight('bold')->placeholder('Untitled')->description(fn ($record) => $record->link),
            Tables\Columns\TextColumn::make('position')->badge()->color('gray')->formatStateUsing(fn ($state) => ucfirst((string) $state)),
            Tables\Columns\ToggleColumn::make('is_active')->label('Visible'),
        ])->defaultSort('sort_order')->reorderable('sort_order')->striped()
          ->recordUrl(fn ($record) => static::getUrl('edit', ['record' => $record]))
          ->filters([Tables\Filters\SelectFilter::make('position')->options(['home' => 'Home', 'shop' => 'Shop', 'promo' => 'Promotional'])])
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\EditAction::make(),
                  Tables\Actions\DeleteAction::make(),
              ]),
          ])
          ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
          ->emptyStateHeading('No banners yet');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
