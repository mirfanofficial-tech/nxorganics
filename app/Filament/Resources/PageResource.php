<?php
namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Storefront';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                    Forms\Components\Section::make('Page')->icon('heroicon-o-document-text')->schema([
                        Forms\Components\TextInput::make('title')->required()->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set, ?\App\Models\Page $record) => $record ? null : $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->prefix('/page/'),
                        Forms\Components\RichEditor::make('content'),
                    ]),
                    Forms\Components\Section::make('Search engine (SEO)')->icon('heroicon-o-magnifying-glass')->collapsible()->collapsed()->schema([
                        Forms\Components\TextInput::make('meta_title')->maxLength(70),
                        Forms\Components\Textarea::make('meta_description')->rows(2)->maxLength(170),
                    ]),
                ]),
                Forms\Components\Section::make('Publishing')->icon('heroicon-o-paper-airplane')->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Toggle::make('is_published')->label('Published')->default(true),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->searchable()->sortable()->weight('bold')->description(fn ($record) => '/page/' . $record->slug),
            Tables\Columns\ToggleColumn::make('is_published')->label('Published'),
            Tables\Columns\TextColumn::make('updated_at')->label('Updated')->since()->sortable(),
        ])->striped()->defaultSort('title')
          ->recordUrl(fn ($record) => static::getUrl('edit', ['record' => $record]))
          ->filters([Tables\Filters\TernaryFilter::make('is_published')->label('Published')])
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\Action::make('view')->label('View on store')->icon('heroicon-o-arrow-top-right-on-square')->url(fn ($record) => url('/page/' . $record->slug), true),
                  Tables\Actions\EditAction::make(),
                  Tables\Actions\DeleteAction::make(),
              ]),
          ])
          ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
          ->emptyStateHeading('No pages yet');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
