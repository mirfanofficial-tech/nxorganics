<?php
namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages;
use App\Models\Faq;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Storefront';
    protected static ?int $navigationSort = 8;
    protected static ?string $modelLabel = 'FAQ';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Section::make('Question & answer')->icon('heroicon-o-question-mark-circle')->columnSpan(['lg' => 2])->schema([
                    Forms\Components\TextInput::make('question')->required()->maxLength(191),
                    Forms\Components\Textarea::make('answer')->required()->rows(6),
                ]),
                Forms\Components\Section::make('Display')->icon('heroicon-o-eye')->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Toggle::make('is_active')->label('Show on the Contact page')->default(true),
                    Forms\Components\TextInput::make('sort_order')->numeric()->integer()->default(0)->helperText('Lower numbers first.'),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('question')->searchable()->weight('bold')->limit(80)->description(fn ($record) => \Illuminate\Support\Str::limit((string) $record->answer, 90)),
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
          ->emptyStateHeading('No FAQs yet');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFaqs::route('/'),
            'create' => Pages\CreateFaq::route('/create'),
            'edit' => Pages\EditFaq::route('/{record}/edit'),
        ];
    }
}
