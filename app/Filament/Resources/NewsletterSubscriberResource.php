<?php
namespace App\Filament\Resources;

use App\Filament\Resources\NewsletterSubscriberResource\Pages;
use App\Models\NewsletterSubscriber;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NewsletterSubscriberResource extends Resource
{
    protected static ?string $model = NewsletterSubscriber::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Inbox';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Newsletter';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('email')->searchable()->copyable()->weight('bold')->icon('heroicon-m-envelope'),
            Tables\Columns\ToggleColumn::make('is_active')->label('Subscribed'),
            Tables\Columns\TextColumn::make('created_at')->label('Joined')->since()->sortable()->description(fn ($record) => $record->created_at?->format('d M Y')),
        ])->defaultSort('created_at', 'desc')->striped()
          ->filters([Tables\Filters\TernaryFilter::make('is_active')->label('Subscribed')])
          ->headerActions([
              Tables\Actions\Action::make('export')->label('Export CSV')->icon('heroicon-o-arrow-down-tray')->color('gray')
                  ->action(fn () => response()->streamDownload(function () {
                      echo "email,subscribed,joined\n";
                      foreach (\App\Models\NewsletterSubscriber::orderBy('created_at')->cursor() as $r) {
                          echo '"' . str_replace('"', '""', $r->email) . '",' . ($r->is_active ? 'yes' : 'no') . ',' . $r->created_at?->toDateString() . "\n";
                      }
                  }, 'subscribers-' . now()->format('Y-m-d') . '.csv')),
          ])
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\EditAction::make(),
                  Tables\Actions\DeleteAction::make(),
              ]),
          ])
          ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
          ->emptyStateHeading('No subscribers yet')->emptyStateDescription('Emails collected from the home page newsletter form appear here.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewsletterSubscribers::route('/'),
            'edit' => Pages\EditNewsletterSubscriber::route('/{record}/edit'),
        ];
    }
}
