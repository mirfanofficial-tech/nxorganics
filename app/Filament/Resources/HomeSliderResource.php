<?php
namespace App\Filament\Resources;

use App\Filament\Resources\HomeSliderResource\Pages;
use App\Models\HomeSlider;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HomeSliderResource extends Resource
{
    protected static ?string $model = HomeSlider::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Storefront';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Home Sliders';
    protected static ?string $modelLabel = 'Slide';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Section::make('Slide')->icon('heroicon-o-photo')->columnSpan(['lg' => 2])->columns(2)
                    ->description('Active slides replace the single hero on the home page and rotate automatically. Leave title/subtitle empty to use the Hero defaults from Home Page settings.')->schema([
                    Forms\Components\FileUpload::make('image')->image()->directory('sliders')->required()->imageEditor()->columnSpanFull(),
                    Forms\Components\TextInput::make('title')->maxLength(191),
                    Forms\Components\TextInput::make('subtitle')->maxLength(191),
                    Forms\Components\TextInput::make('button_text')->maxLength(60),
                    Forms\Components\TextInput::make('button_link')->prefixIcon('heroicon-o-link')->helperText('e.g. /shop, /shop?category=hair-care or https://…')->maxLength(191),
                ]),
                Forms\Components\Section::make('Visibility')->icon('heroicon-o-eye')->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Toggle::make('is_active')->label('Show in the slider')->default(true),
                    Forms\Components\TextInput::make('sort_order')->numeric()->integer()->default(0)->helperText('Lower numbers first.'),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image')->label('')->width(120)->height(56)->extraImgAttributes(['style' => 'object-fit:cover;border-radius:10px']),
            Tables\Columns\TextColumn::make('title')->searchable()->limit(40)->weight('bold')->placeholder('Uses Home Page defaults')->description(fn ($record) => $record->subtitle),
            Tables\Columns\TextColumn::make('button_text')->label('Button')->badge()->color('gray')->placeholder('—'),
            Tables\Columns\ToggleColumn::make('is_active')->label('Visible'),
        ])->defaultSort('sort_order')->reorderable('sort_order')->striped()
          ->recordUrl(fn ($record) => static::getUrl('edit', ['record' => $record]))
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\EditAction::make(),
                  Tables\Actions\DeleteAction::make(),
              ]),
          ])
          ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
          ->emptyStateHeading('No slides yet')->emptyStateDescription('Without active slides the home page shows the single hero from Home Page settings.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHomeSliders::route('/'),
            'create' => Pages\CreateHomeSlider::route('/create'),
            'edit' => Pages\EditHomeSlider::route('/{record}/edit'),
        ];
    }
}
