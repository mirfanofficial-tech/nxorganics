<?php
namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Sales';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Section::make('Review')->icon('heroicon-o-star')->columnSpan(['lg' => 2])->columns(2)->schema([
                    Forms\Components\Select::make('product_id')->label('Product')->relationship('product', 'name')->searchable()->preload()->required()->columnSpanFull(),
                    Forms\Components\TextInput::make('name')->label('Reviewer name')->required()->prefixIcon('heroicon-o-user'),
                    Forms\Components\Select::make('rating')->options([5 => '★★★★★  5', 4 => '★★★★☆  4', 3 => '★★★☆☆  3', 2 => '★★☆☆☆  2', 1 => '★☆☆☆☆  1'])->default(5)->required()->native(false)->selectablePlaceholder(false),
                    Forms\Components\Textarea::make('comment')->rows(5)->columnSpanFull(),
                ]),
                Forms\Components\Section::make('Moderation')->icon('heroicon-o-shield-check')->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Toggle::make('is_approved')->label('Approved')->helperText('Approved reviews appear on the product page and count towards its rating.'),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->label('Reviewer')->searchable()->weight('bold')
                ->description(fn (Review $r) => $r->product?->name),
            Tables\Columns\TextColumn::make('rating')->sortable()
                ->formatStateUsing(fn ($state) => str_repeat('★', (int) $state) . str_repeat('☆', 5 - (int) $state))
                ->color(fn ($state) => (int) $state >= 4 ? 'success' : ((int) $state === 3 ? 'warning' : 'danger')),
            Tables\Columns\TextColumn::make('comment')->limit(80)->wrap()->placeholder('—'),
            Tables\Columns\ToggleColumn::make('is_approved')->label('Approved'),
            Tables\Columns\TextColumn::make('created_at')->label('Submitted')->since()->sortable(),
        ])->defaultSort('created_at', 'desc')
          ->striped()
          ->recordUrl(fn (Review $r) => static::getUrl('edit', ['record' => $r]))
          ->filters([
              Tables\Filters\SelectFilter::make('rating')->options([5 => '5 stars', 4 => '4 stars', 3 => '3 stars', 2 => '2 stars', 1 => '1 star']),
              Tables\Filters\SelectFilter::make('product')->relationship('product', 'name')->searchable()->preload(),
          ])
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\Action::make('approve')->label('Approve')->icon('heroicon-o-check-circle')->color('success')
                      ->visible(fn (Review $r) => !$r->is_approved)->action(fn (Review $r) => $r->update(['is_approved' => true])),
                  Tables\Actions\Action::make('unapprove')->label('Unapprove')->icon('heroicon-o-x-circle')
                      ->visible(fn (Review $r) => $r->is_approved)->action(fn (Review $r) => $r->update(['is_approved' => false])),
                  Tables\Actions\EditAction::make(),
                  Tables\Actions\DeleteAction::make(),
              ]),
          ])
          ->bulkActions([Tables\Actions\BulkActionGroup::make([
              Tables\Actions\BulkAction::make('approve')->label('Approve selected')->icon('heroicon-o-check-circle')->deselectRecordsAfterCompletion()
                  ->action(fn ($records) => $records->each->update(['is_approved' => true])),
              Tables\Actions\BulkAction::make('unapprove')->label('Unapprove selected')->icon('heroicon-o-x-circle')->deselectRecordsAfterCompletion()
                  ->action(fn ($records) => $records->each->update(['is_approved' => false])),
              Tables\Actions\DeleteBulkAction::make(),
          ])])
          ->emptyStateHeading('No reviews yet')
          ->emptyStateDescription('Customer reviews submitted on product pages appear here for approval.');
    }

    public static function getNavigationBadge(): ?string
    {
        $n = Review::where('is_approved', false)->count();
        return $n ? (string) $n : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
