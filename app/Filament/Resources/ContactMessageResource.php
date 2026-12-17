<?php
namespace App\Filament\Resources;

use App\Filament\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Inbox';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Section::make('Message')->icon('heroicon-o-envelope-open')->columnSpan(['lg' => 2])->schema([
                    Forms\Components\TextInput::make('subject')->disabled(),
                    Forms\Components\Textarea::make('message')->disabled()->rows(8),
                ]),
                Forms\Components\Group::make()->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Section::make('From')->icon('heroicon-o-user')->schema([
                        Forms\Components\TextInput::make('name')->disabled()->prefixIcon('heroicon-o-user'),
                        Forms\Components\TextInput::make('email')->disabled()->prefixIcon('heroicon-o-envelope'),
                        Forms\Components\TextInput::make('phone')->disabled()->prefixIcon('heroicon-o-phone'),
                    ]),
                    Forms\Components\Section::make('Status')->icon('heroicon-o-flag')->schema([
                        Forms\Components\Toggle::make('is_read')->label('Mark as read'),
                    ]),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\IconColumn::make('is_read')->label('')->boolean()->trueIcon('heroicon-o-envelope-open')->falseIcon('heroicon-s-envelope')->trueColor('gray')->falseColor('warning'),
            Tables\Columns\TextColumn::make('name')->searchable()->description(fn ($record) => $record->email ?: $record->phone)
                ->weight(fn ($record) => $record->is_read ? 'medium' : 'bold'),
            Tables\Columns\TextColumn::make('subject')->limit(40)->weight(fn ($record) => $record->is_read ? 'normal' : 'bold')->description(fn ($record) => \Illuminate\Support\Str::limit((string) $record->message, 70)),
            Tables\Columns\TextColumn::make('created_at')->label('Received')->since()->sortable(),
        ])->defaultSort('created_at', 'desc')->striped()
          ->recordUrl(fn ($record) => static::getUrl('edit', ['record' => $record]))
          ->filters([Tables\Filters\TernaryFilter::make('is_read')->label('Read')])
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\Action::make('read')->label('Mark read')->icon('heroicon-o-check')->visible(fn ($record) => !$record->is_read)->action(fn ($record) => $record->update(['is_read' => true])),
                  Tables\Actions\Action::make('whatsapp')->label('Reply on WhatsApp')->icon('heroicon-o-chat-bubble-left-right')
                      ->visible(fn ($record) => filled($record->phone))->url(fn ($record) => 'https://wa.me/92' . ltrim(substr(preg_replace('/\D+/', '', (string) $record->phone), -10), '0'), true),
                  Tables\Actions\Action::make('email')->label('Reply by email')->icon('heroicon-o-envelope')
                      ->visible(fn ($record) => filled($record->email))->url(fn ($record) => 'mailto:' . $record->email . '?subject=' . rawurlencode('Re: ' . $record->subject), true),
                  Tables\Actions\EditAction::make()->label('Open'),
                  Tables\Actions\DeleteAction::make(),
              ]),
          ])
          ->bulkActions([Tables\Actions\BulkActionGroup::make([
              Tables\Actions\BulkAction::make('read')->label('Mark as read')->icon('heroicon-o-check')->deselectRecordsAfterCompletion()->action(fn ($records) => $records->each->update(['is_read' => true])),
              Tables\Actions\DeleteBulkAction::make(),
          ])])
          ->emptyStateHeading('Inbox is empty')->emptyStateDescription('Messages sent from the Contact page appear here.');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $n = ContactMessage::where('is_read', false)->count();
        return $n ? (string) $n : null;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactMessages::route('/'),
            'edit' => Pages\EditContactMessage::route('/{record}/edit'),
        ];
    }
}
