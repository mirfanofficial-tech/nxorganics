<?php
namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Storefront';
    protected static ?int $navigationSort = 7;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Section::make('Testimonial')->icon('heroicon-o-chat-bubble-left-ellipsis')->columnSpan(['lg' => 2])->columns(2)->schema([
                    Forms\Components\TextInput::make('name')->required()->maxLength(191)->prefixIcon('heroicon-o-user'),
                    Forms\Components\TextInput::make('location')->label('City')->maxLength(191)->prefixIcon('heroicon-o-map-pin'),
                    Forms\Components\Textarea::make('message')->required()->rows(5)->columnSpanFull(),
                ]),
                Forms\Components\Section::make('Display')->icon('heroicon-o-eye')->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Select::make('rating')->options([5 => '★★★★★  5', 4 => '★★★★☆  4', 3 => '★★★☆☆  3', 2 => '★★☆☆☆  2', 1 => '★☆☆☆☆  1'])->default(5)->required()->native(false)->selectablePlaceholder(false),
                    Forms\Components\Toggle::make('is_active')->label('Show on the home page')->default(true),
                    Forms\Components\TextInput::make('sort_order')->numeric()->integer()->default(0),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->weight('bold')->description(fn ($record) => $record->location),
            Tables\Columns\TextColumn::make('rating')->formatStateUsing(fn ($state) => str_repeat('★', (int) $state) . str_repeat('☆', 5 - (int) $state))->color('warning'),
            Tables\Columns\TextColumn::make('message')->limit(90)->wrap(),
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
          ->emptyStateHeading('No testimonials yet');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
